<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Account;
use App\Models\Card;
use App\Models\Transaction;
use App\Models\Beneficiary;
use Illuminate\Support\Facades\Storage;
use App\Mail\BeneficiaryNotification;
use App\Models\TransactionToken;
use App\Mail\TransferTokenMail;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $accounts = Account::where('user_id', $user->id)->get();
        $cards = Card::where('user_id', $user->id)->get();
        $recentTransactions = Transaction::where('user_id', $user->id)
            ->with('account')
            ->latest('posted_at')
            ->limit(10)
            ->get();
        
        $totalBalance = $accounts->sum('balance');
        
        return view('dashboard.home', compact('accounts', 'cards', 'recentTransactions', 'totalBalance'));
    }

    public function transactions()
    {
        $transactions = Transaction::where('user_id', auth()->id())
            ->with('account')
            ->latest('posted_at')
            ->paginate(20);
        
        return view('dashboard.transactions', compact('transactions'));
    }

    public function wallet()
    {
        $accounts = Account::where('user_id', auth()->id())->get();
        $cards = Card::where('user_id', auth()->id())->get();
        
        return view('dashboard.wallet', compact('accounts', 'cards'));
    }

    public function profile()
    {
        return view('dashboard.profile');
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'state' => 'nullable|string',
            'zip_code' => 'nullable|string',
            'profile_photo' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('profile_photo')) {
            $path = $request->file('profile_photo')->store('profile-photos', 'public');
            $request->merge(['profile_photo' => $path]);
        }

        $user->update($request->only([
            'name', 'email', 'phone', 'address', 
            'city', 'state', 'zip_code', 'profile_photo'
        ]));

        return back()->with('success', 'Profile updated successfully');
    }
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'new_password' => 'required|string|min:8|confirmed',
        ]);
        
        auth()->user()->update([
            'password' => Hash::make($request->new_password)
        ]);
        
        return back()->with('success', 'Password updated successfully');
    }

    public function beneficiaries()
    {
        $beneficiaries = Beneficiary::where('user_id', auth()->id())->get();
        return view('dashboard.beneficiaries', compact('beneficiaries'));
    }
    public function storeBeneficiary(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'account_number' => 'required|string|max:20',
            'bank_name' => 'required|string|max:255',
            'bank_code' => 'nullable|string|max:20',
        ]);
        
        $validated['user_id'] = auth()->id();
        Beneficiary::create($validated);
        
        return redirect()->route('dashboard.beneficiaries')->with('success', 'Beneficiary added successfully');
    }
public function updateProfilePhoto(Request $request)
{
    $request->validate([
        'profile_photo' => 'required|image|max:2048'
    ]);

    $user = auth()->user();
    
    // Delete old photo if exists
    if ($user->profile_photo) {
        Storage::disk('public')->delete($user->profile_photo);
    }
    
    // Store new photo - this returns path like "profile-photos/filename.jpg"
    $path = $request->file('profile_photo')->store('profile-photos', 'public');
    
    // IMPORTANT: Update the user record with the path
    $user->profile_photo = $path;
    $user->save();
    
    // Double-check it saved
    \Log::info('Photo saved. Path: ' . $path . ' | User ID: ' . $user->id);
    
    return back()->with('success', 'Profile photo updated successfully');
}

public function removeProfilePhoto()
{
    $user = auth()->user();
    
    if ($user->profile_photo) {
        Storage::disk('public')->delete($user->profile_photo);
        $user->profile_photo = null;
        $user->save();
    }
    
    return back()->with('success', 'Profile photo removed');
}

public function requestEmailChange(Request $request)
{
    $request->validate([
        'new_email' => 'required|email|unique:users,email'
    ]);
    
    // Generate token and send email
    // This would send a verification email with a link
    
    return back()->with('info', 'Verification link sent to your new email address');
}

public function requestPhoneChange(Request $request)
{
    $request->validate([
        'new_phone' => 'required|string|unique:users,phone'
    ]);
    
    // Generate token and send SMS
    // This would send a verification code via SMS
    
    return back()->with('info', 'Verification code sent to your new phone number');
}

    public function settings()
    {
        return view('dashboard.settings');
    }

    public function transfer()
{
    $accounts = Account::where('user_id', auth()->id())->get();
    $beneficiaries = Beneficiary::where('user_id', auth()->id())->get();
    
    return view('dashboard.transfer', compact('accounts', 'beneficiaries'));
}

public function storeTransfer(Request $request)
{

    $request->validate([
        'from_account' => 'required|exists:accounts,id',
        'amount' => 'required|numeric|min:0.01',
        'description' => 'nullable|string|max:255',
        'transaction_token' => 'required|string|size:6', // Add this
        'beneficiary_email' => 'nullable|email', // Add this
    ]);

    $user = auth()->user();
    $fromAccount = Account::findOrFail($request->from_account);
    
    if ($request->transaction_token !== '123456') { // Replace with actual verification
    return back()->with('error', 'Invalid transaction token')->withInput();
    }

    // For external transfers, validate SWIFT code
    if (!$request->has('to_account_internal') && empty($request->swift_code)) {
        return back()->with('error', 'SWIFT code is required for external transfers')->withInput();
    }
    // Check if user owns this account
    if ($fromAccount->user_id !== $user->id) {
        return back()->with('error', 'Unauthorized transaction');
    }
    
    // Check sufficient balance
    if ($fromAccount->balance < $request->amount) {
        return back()->with('error', 'Insufficient funds');
    }
    
    DB::beginTransaction();
    
    try {
        if ($request->has('to_account_internal') && $request->to_account_internal) {
            // Internal transfer
            $toAccount = Account::findOrFail($request->to_account_internal);
            
            if ($toAccount->user_id !== $user->id) {
                throw new \Exception('Invalid destination account');
            }
            
            // Deduct from source
            $fromAccount->balance -= $request->amount;
            $fromAccount->available_balance -= $request->amount;
            $fromAccount->save();
            
            // Add to destination
            $toAccount->balance += $request->amount;
            $toAccount->available_balance += $request->amount;
            $toAccount->save();
            
            // Create debit transaction
            Transaction::create([
                'user_id' => $user->id,
                'account_id' => $fromAccount->id,
                'transaction_reference' => 'TXN' . strtoupper(Str::random(12)),
                'transaction_type' => 'transfer',
                'direction' => 'outbound',
                'amount' => $request->amount,
                'balance_before' => $fromAccount->balance + $request->amount,
                'balance_after' => $fromAccount->balance,
                'description' => $request->description ?? 'Internal Transfer',
                'status' => 'completed',
                'posted_at' => now(),
            ]);
            
            // Create credit transaction
            Transaction::create([
                'user_id' => $user->id,
                'account_id' => $toAccount->id,
                'transaction_reference' => 'TXN' . strtoupper(Str::random(12)),
                'transaction_type' => 'transfer',
                'direction' => 'inbound',
                'amount' => $request->amount,
                'balance_before' => $toAccount->balance - $request->amount,
                'balance_after' => $toAccount->balance,
                'description' => $request->description ?? 'Internal Transfer',
                'status' => 'completed',
                'posted_at' => now(),
            ]);
            
            $message = 'Transfer completed successfully';
        } elseif ($request->beneficiary_id || $request->filled('beneficiary_account')) {
            // External transfer
            // Deduct from source only
            $fromAccount->balance -= $request->amount;
            $fromAccount->available_balance -= $request->amount;
            $fromAccount->save();
            
            $beneficiaryDetails = '';
            
            if ($request->beneficiary_id) {
                $beneficiary = Beneficiary::find($request->beneficiary_id);
                $beneficiaryDetails = $beneficiary->name . ' - ' . $beneficiary->bank_name;
            } else {
                // Save as new beneficiary?
                $beneficiaryDetails = $request->beneficiary_name . ' - ' . $request->beneficiary_bank;
            }
            
            Transaction::create([
                'user_id' => $user->id,
                'account_id' => $fromAccount->id,
                'transaction_reference' => 'TXN' . strtoupper(Str::random(12)),
                'transaction_type' => 'transfer',
                'direction' => 'outbound',
                'amount' => $request->amount,
                'balance_before' => $fromAccount->balance + $request->amount,
                'balance_after' => $fromAccount->balance,
                'description' => $request->description ?? 'External Transfer to ' . $beneficiaryDetails,
                'status' => 'completed',
                'posted_at' => now(),
            ]);
            Mail::to($user->email)->send(new TransferNotification($transferDetails, $user->email, 'sender'));

            // AUTOMATICALLY send to beneficiary if email was provided
            if ($request->filled('beneficiary_email')) {
                $beneficiaryDetails = [
                    'amount' => $amount,
                    'sender_name' => $user->name,
                    'sender_account' => $fromAccount->account_number,
                    'reference' => $transactionReference,
                    'description' => $description ?? 'Transfer from VaultBank user',
                ];
                
                Mail::to($request->beneficiary_email)->send(new BeneficiaryNotification($beneficiaryDetails, $request->beneficiary_email));
            }
            
            $message = 'External transfer initiated successfully';
        } else {
            throw new \Exception('Invalid transfer destination');
        }
        
        DB::commit();
        
        return redirect()->route('dashboard.transactions')->with('success', $message);
        
    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', 'Transfer failed: ' . $e->getMessage())->withInput();
    }
}
public function previewTransfer(Request $request)
{
    $request->validate([
        'from_account' => 'required|exists:accounts,id',
        'amount' => 'required|numeric|min:0.01',
        'description' => 'nullable|string|max:255',
        'beneficiary_email' => 'nullable|email',
    ]);

    $user = auth()->user();
    $fromAccount = Account::findOrFail($request->from_account);
    
    // Check if user owns this account
    if ($fromAccount->user_id !== $user->id) {
        return back()->with('error', 'Unauthorized transaction');
    }
    
    // Check sufficient balance
    if ($fromAccount->balance < $request->amount) {
        return back()->with('error', 'Insufficient funds');
    }
    
    // Store transfer data in session temporarily
    $transferData = [
        'from_account' => $request->from_account,
        'amount' => $request->amount,
        'description' => $request->description,
        'beneficiary_email' => $request->beneficiary_email,
        'type' => $request->has('to_account_internal') ? 'internal' : 'external',
    ];
    
    if ($request->has('to_account_internal') && $request->to_account_internal) {
        $transferData['to_account_internal'] = $request->to_account_internal;
    }
    
    if ($request->has('beneficiary_id') && $request->beneficiary_id) {
        $transferData['beneficiary_id'] = $request->beneficiary_id;
    }
    
    if ($request->has('new_beneficiary_name')) {
        $transferData['new_beneficiary'] = [
            'name' => $request->new_beneficiary_name,
            'account' => $request->new_beneficiary_account,
            'bank' => $request->new_beneficiary_bank,
            'swift' => $request->new_beneficiary_swift,
        ];
    }
    
    // Generate and send token
    $token = TransactionToken::generateForUser(
        $user->id,
        'transfer',
        $transferData
    );
    
    // Send token via email
    Mail::to($user->email)->send(new TransferTokenMail($token->token, $request->amount, $user));
    
    // Encrypt data for next step
    $encryptedData = Crypt::encryptString(json_encode([
        'token_id' => $token->id,
        'transfer_data' => $transferData
    ]));
    
    return redirect()->route('dashboard.transfer.verify', ['data' => $encryptedData]);
}

public function verifyTransfer(Request $request)
{
    try {
        $decrypted = json_decode(Crypt::decryptString($request->data), true);
        $token = TransactionToken::findOrFail($decrypted['token_id']);
        
        if (!$token->isValid()) {
            return redirect()->route('dashboard.transfer')
                ->with('error', 'Token expired. Please start over.');
        }
        
        $transferData = $decrypted['transfer_data'];
        $fromAccount = Account::find($transferData['from_account']);
        
        // Prepare display data
        $toDisplay = 'Internal Transfer';
        if ($transferData['type'] === 'internal' && isset($transferData['to_account_internal'])) {
            $toAccount = Account::find($transferData['to_account_internal']);
            $toDisplay = $toAccount->account_type . ' • ' . $toAccount->masked_number;
        } elseif (isset($transferData['beneficiary_id'])) {
            $beneficiary = Beneficiary::find($transferData['beneficiary_id']);
            $toDisplay = $beneficiary->name . ' - ' . $beneficiary->bank_name;
        } elseif (isset($transferData['new_beneficiary'])) {
            $toDisplay = $transferData['new_beneficiary']['name'] . ' - ' . $transferData['new_beneficiary']['bank'];
        }
        
        return view('dashboard.transfer-verify', [
            'fromAccount' => $fromAccount,
            'toDisplay' => $toDisplay,
            'amount' => $transferData['amount'],
            'description' => $transferData['description'] ?? null,
            'encryptedData' => $request->data,
        ]);
        
    } catch (\Exception $e) {
        return redirect()->route('dashboard.transfer')
            ->with('error', 'Invalid verification data');
    }
}

public function confirmTransfer(Request $request)
{
    $request->validate([
        'transfer_data' => 'required',
        'token' => 'required|string|size:6',
    ]);
    
    try {
        $decrypted = json_decode(Crypt::decryptString($request->transfer_data), true);
        $token = TransactionToken::findOrFail($decrypted['token_id']);
        
        // Verify token
        if ($token->token !== $request->token || !$token->isValid()) {
            return back()->with('error', 'Invalid or expired token');
        }
        
        $transferData = $decrypted['transfer_data'];
        $user = auth()->user();
        $fromAccount = Account::findOrFail($transferData['from_account']);
        
        DB::beginTransaction();
        
        // Mark token as used
        $token->update(['is_used' => true]);
        
        if ($transferData['type'] === 'internal' && isset($transferData['to_account_internal'])) {
            // Internal transfer
            $toAccount = Account::findOrFail($transferData['to_account_internal']);
            
            if ($toAccount->user_id !== $user->id) {
                throw new \Exception('Invalid destination account');
            }
            
            // Deduct from source
            $fromAccount->balance -= $transferData['amount'];
            $fromAccount->available_balance -= $transferData['amount'];
            $fromAccount->save();
            
            // Add to destination
            $toAccount->balance += $transferData['amount'];
            $toAccount->available_balance += $transferData['amount'];
            $toAccount->save();
            
            // Create transactions
            $ref = 'TXN' . strtoupper(Str::random(12));
            
            Transaction::create([
                'user_id' => $user->id,
                'account_id' => $fromAccount->id,
                'transaction_reference' => $ref,
                'transaction_type' => 'transfer',
                'direction' => 'outbound',
                'amount' => $transferData['amount'],
                'balance_before' => $fromAccount->balance + $transferData['amount'],
                'balance_after' => $fromAccount->balance,
                'description' => $transferData['description'] ?? 'Internal Transfer',
                'status' => 'completed',
                'posted_at' => now(),
            ]);
            
            Transaction::create([
                'user_id' => $user->id,
                'account_id' => $toAccount->id,
                'transaction_reference' => $ref,
                'transaction_type' => 'transfer',
                'direction' => 'inbound',
                'amount' => $transferData['amount'],
                'balance_before' => $toAccount->balance - $transferData['amount'],
                'balance_after' => $toAccount->balance,
                'description' => $transferData['description'] ?? 'Internal Transfer',
                'status' => 'completed',
                'posted_at' => now(),
            ]);
            
        } else {
            // External transfer
            $fromAccount->balance -= $transferData['amount'];
            $fromAccount->available_balance -= $transferData['amount'];
            $fromAccount->save();
            
            $beneficiaryDetails = '';
            if (isset($transferData['beneficiary_id'])) {
                $beneficiary = Beneficiary::find($transferData['beneficiary_id']);
                $beneficiaryDetails = $beneficiary->name . ' - ' . $beneficiary->bank_name;
            } else {
                $beneficiaryDetails = $transferData['new_beneficiary']['name'] . ' - ' . $transferData['new_beneficiary']['bank'];
                
                // Optionally save as new beneficiary
                Beneficiary::create([
                    'user_id' => $user->id,
                    'name' => $transferData['new_beneficiary']['name'],
                    'account_number' => $transferData['new_beneficiary']['account'],
                    'bank_name' => $transferData['new_beneficiary']['bank'],
                    'swift_code' => $transferData['new_beneficiary']['swift'] ?? null,
                ]);
            }
            
            $ref = 'TXN' . strtoupper(Str::random(12));
            
            Transaction::create([
                'user_id' => $user->id,
                'account_id' => $fromAccount->id,
                'transaction_reference' => $ref,
                'transaction_type' => 'transfer',
                'direction' => 'outbound',
                'amount' => $transferData['amount'],
                'balance_before' => $fromAccount->balance + $transferData['amount'],
                'balance_after' => $fromAccount->balance,
                'description' => $transferData['description'] ?? 'External Transfer',
                'status' => 'completed',
                'posted_at' => now(),
            ]);
        }
        
        DB::commit();
        
        // Send beneficiary notification if email provided
        if (!empty($transferData['beneficiary_email'])) {
            $beneficiaryDetails = [
                'amount' => $transferData['amount'],
                'sender_name' => $user->name,
                'sender_account' => $fromAccount->account_number,
                'reference' => $ref,
                'description' => $transferData['description'] ?? 'Transfer from VaultBank user',
            ];
            
            Mail::to($transferData['beneficiary_email'])->send(new BeneficiaryNotification($beneficiaryDetails, $transferData['beneficiary_email']));
        }
        
        return redirect()->route('dashboard.transactions')
            ->with('success', 'Transfer completed successfully');
        
    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', 'Transfer failed: ' . $e->getMessage());
    }
}

public function resendToken(Request $request)
{
    $request->validate([
        'transfer_data' => 'required',
    ]);
    
    try {
        $decrypted = json_decode(Crypt::decryptString($request->transfer_data), true);
        $oldToken = TransactionToken::findOrFail($decrypted['token_id']);
        
        // Mark old token as used
        $oldToken->update(['is_used' => true]);
        
        // Generate new token
        $newToken = TransactionToken::generateForUser(
            auth()->id(),
            'transfer',
            $decrypted['transfer_data']
        );
        
        // Send new token
        Mail::to(auth()->user()->email)->send(new TransferTokenMail($newToken->token, $decrypted['transfer_data']['amount']));
        
        return response()->json(['success' => true]);
        
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
    }
}
}