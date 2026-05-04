@extends('layouts.dashboard')

@section('content')
<style>
    .glass-card {
        background: rgba(12, 20, 35, 0.75);
        backdrop-filter: blur(18px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 1.5rem;
        padding: 2.5rem;
        max-width: 900px;
        margin: 0 auto;
    }
    .form-control-custom {
        background-color: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: var(--text-primary);
        border-radius: 0.75rem;
        padding: 0.75rem 1rem;
        transition: all 0.2s;
    }
    .form-control-custom:focus {
        background-color: rgba(255, 255, 255, 0.1);
        border-color: var(--accent-color);
        box-shadow: 0 0 0 3px var(--accent-glow);
        color: white;
    }
    .form-control-custom option {
        background-color: #0f172a;
        color: white;
    }
    .form-label {
        font-weight: 600;
        color: var(--text-secondary);
    }
    .btn-primary-custom {
        background: linear-gradient(135deg, #7C3AED, #3B82F6);
        border: none;
        color: white;
        font-weight: 600;
        padding: 0.75rem 1.5rem;
        border-radius: 2rem;
        transition: all 0.2s;
    }
    .btn-primary-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(124, 58, 237, 0.3);
    }
    .btn-secondary-custom {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: var(--text-primary);
        font-weight: 600;
        padding: 0.75rem 1.5rem;
        border-radius: 2rem;
        transition: all 0.2s;
    }
    .btn-secondary-custom:hover {
        background: rgba(255, 255, 255, 0.2);
        border-color: rgba(255, 255, 255, 0.3);
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 style="font-weight: 700;">Add New Fee</h1>
    <a href="{{ route('fees.index') }}" class="btn btn-secondary-custom">
        <i class="fas fa-arrow-left me-2"></i> Back to List
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="glass-card">
            <form action="{{ route('fees.store') }}" method="POST">
                @csrf
                
                <h5 class="mb-3" style="color: #A5F3FC;"><i class="fas fa-info-circle me-2"></i>Student & Fee Type</h5>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="student_id" class="form-label">Student</label>
                        <select name="student_id" id="student_id" class="form-control form-control-custom" required>
                            <option value="">Select Student</option>
                            @foreach ($students as $student)
                                <option value="{{ $student->id }}">{{ $student->name }} ({{ $student->student_id }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="fee_type" class="form-label">Fee Type</label>
                        <select name="fee_type" id="fee_type" class="form-control form-control-custom" required>
                            <option value="">Select Fee Type</option>
                            <option value="tuition">Tuition</option>
                            <option value="hostel">Hostel</option>
                            <option value="library">Library</option>
                            <option value="transportation">Transportation</option>
                            <option value="exam">Exam Fees</option>
                            <option value="registration">Registration</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>

                <h5 class="mb-3 mt-4" style="color: #A5F3FC;"><i class="fas fa-dollar-sign me-2"></i>Payment Information</h5>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="amount" class="form-label">Amount</label>
                        <input type="number" name="amount" id="amount" class="form-control form-control-custom" placeholder="e.g., 5000" step="0.01" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-control form-control-custom" required>
                            <option value="unpaid">Unpaid</option>
                            <option value="paid">Paid</option>
                            <option value="pending">Pending</option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="due_date" class="form-label">Due Date</label>
                        <input type="date" name="due_date" id="due_date" class="form-control form-control-custom">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="payment_date" class="form-label">Payment Date</label>
                        <input type="date" name="payment_date" id="payment_date" class="form-control form-control-custom">
                    </div>
                </div>

                <h5 class="mb-3 mt-4" style="color: #A5F3FC;"><i class="fas fa-credit-card me-2"></i>Payment Details</h5>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="payment_method" class="form-label">Payment Method</label>
                        <select name="payment_method" id="payment_method" class="form-control form-control-custom">
                            <option value="">Select Method</option>
                            <option value="cash">Cash</option>
                            <option value="bank_transfer">Bank Transfer</option>
                            <option value="card">Credit/Debit Card</option>
                            <option value="check">Check</option>
                            <option value="online">Online Payment</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="transaction_id" class="form-label">Transaction ID</label>
                        <input type="text" name="transaction_id" id="transaction_id" class="form-control form-control-custom" placeholder="e.g., TXN-2026-0001">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="semester" class="form-label">Semester</label>
                        <input type="text" name="semester" id="semester" class="form-control form-control-custom" placeholder="e.g., Semester 1">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="remarks" class="form-label">Remarks</label>
                    <textarea name="remarks" id="remarks" class="form-control form-control-custom" rows="3" placeholder="Additional notes..."></textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="fas fa-check me-2"></i> Add Fee
                    </button>
                    <a href="{{ route('fees.index') }}" class="btn btn-secondary-custom">
                        <i class="fas fa-times me-2"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
@endpush
