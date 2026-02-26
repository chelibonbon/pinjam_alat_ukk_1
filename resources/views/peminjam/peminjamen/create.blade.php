@extends('layouts.app')

@section('title', 'New Borrowing Request')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold">New Borrowing Request</h1>
    <a href="{{ route('peminjam.alat-motors') }}" class="text-blue-500 hover:text-blue-700">
        <i class="fas fa-arrow-left mr-2"></i>Back to Tools
    </a>
</div>

<!-- Auto-selected tool notification -->
@if(request('tool_id'))
    @php
        $selectedTool = App\Models\AlatMotor::find(request('tool_id'));
    @endphp
    @if($selectedTool)
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
            <div class="flex items-center">
                <i class="fas fa-info-circle text-blue-600 mr-3"></i>
                <div>
                    <p class="text-sm text-blue-800 font-medium">
                        Tool automatically selected: {{ $selectedTool->name }} ({{ $selectedTool->code }})
                    </p>
                    <p class="text-xs text-blue-600 mt-1">
                        You can change the tool selection or proceed with the borrowing request
                    </p>
                </div>
            </div>
        </div>
    @endif
@endif

<div class="bg-white shadow rounded-lg p-6">
    <form method="POST" action="{{ route('peminjam.peminjamen.store') }}">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Select Tool *</label>
                <select name="alat_motor_id" id="toolSelect" required class="border rounded-lg px-3 py-2 w-full">
                    <option value="">Choose a tool</option>
                    @foreach($alatMotors as $alatMotor)
                        <option value="{{ $alatMotor->id }}" 
                                data-price="{{ $alatMotor->daily_rate }}"
                                data-late-fee="{{ $alatMotor->late_fee_per_day }}"
                                {{ old('alat_motor_id') == $alatMotor->id || request('tool_id') == $alatMotor->id ? 'selected' : '' }}>
                            {{ $alatMotor->name }} - {{ $alatMotor->code }} ({{ $alatMotor->available }} available)
                        </option>
                    @endforeach
                </select>
                @error('alat_motor_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Selected Tool Details -->
            <div id="selectedToolDetails" class="hidden">
                <label class="block text-sm font-medium text-gray-700 mb-2">Selected Tool Details</label>
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-600">Name:</span>
                            <span id="selectedToolName" class="font-medium">-</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-600">Code:</span>
                            <span id="selectedToolCode" class="font-medium">-</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-600">Category:</span>
                            <span id="selectedToolCategory" class="font-medium">-</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-600">Available Stock:</span>
                            <span id="selectedToolStock" class="font-medium">-</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Borrow Date *</label>
                <input type="date" name="tanggal_pinjam" id="borrowDate" required 
                       class="border rounded-lg px-3 py-2 w-full"
                       value="{{ old('tanggal_pinjam') ?? now()->format('Y-m-d') }}"
                       min="{{ now()->format('Y-m-d') }}">
                @error('tanggal_pinjam')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Return Date *</label>
                <input type="date" name="tanggal_kembali" id="returnDate" required 
                       class="border rounded-lg px-3 py-2 w-full"
                       value="{{ old('tanggal_kembali') ?? now()->addDays(1)->format('Y-m-d') }}"
                       min="{{ now()->format('Y-m-d') }}">
                @error('tanggal_kembali')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Rental Duration</label>
                <div class="bg-gray-100 rounded-lg px-3 py-2">
                    <span id="duration" class="font-medium">0 days</span>
                </div>
            </div>
        </div>
        
        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Notes (Optional)</label>
            <textarea name="notes" rows="3" class="border rounded-lg px-3 py-2 w-full" 
                      placeholder="Any special requirements or notes...">{{ old('notes') }}</textarea>
            @error('notes')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="mt-6 bg-gray-50 rounded-lg p-4">
            <h3 class="text-lg font-semibold mb-3">Cost Calculation</h3>
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span class="text-gray-600">Daily Rate:</span>
                    <span id="dailyRate" class="font-medium">Rp 0</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Rental Duration:</span>
                    <span id="rentalDuration" class="font-medium">0 days</span>
                </div>
                <div class="flex justify-between text-sm text-orange-600">
                    <span class="text-gray-500">Late Fee (per day):</span>
                    <span id="lateFeeRate" class="font-medium">Rp 0</span>
                </div>
                <div class="border-t pt-2 flex justify-between">
                    <span class="font-semibold">Total Rental Cost:</span>
                    <span id="totalCost" class="font-bold text-green-600">Rp 0</span>
                </div>
            </div>
        </div>
        
        <div class="mt-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-info-circle text-yellow-400"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-yellow-800">Important Information</h3>
                    <div class="mt-2 text-sm text-yellow-700">
                        <ul class="list-disc list-inside space-y-1">
                            <li>Your request will be reviewed and approved by staff</li>
                            <li><strong>Total cost shown is rental cost only</strong> (daily rate × rental days)</li>
                            <li>Late returns will incur additional fees (shown separately for information)</li>
                            <li>Make sure to return the tool in good condition</li>
                            <li>You can track your borrowing status in your dashboard</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('peminjam.alat-motors') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                Cancel
            </a>
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Submit Request
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toolSelect = document.getElementById('toolSelect');
    const borrowDate = document.getElementById('borrowDate');
    const returnDate = document.getElementById('returnDate');
    const duration = document.getElementById('duration');
    const dailyRate = document.getElementById('dailyRate');
    const rentalDuration = document.getElementById('rentalDuration');
    const lateFeeRate = document.getElementById('lateFeeRate');
    const totalCost = document.getElementById('totalCost');

    // Tool data from PHP - safe JSON encoding
    let toolData = [];
    @foreach($alatMotors as $tool)
    toolData.push({
        id: {{ $tool->id }},
        name: {{ Js::encode($tool->name) }},
        code: {{ Js::encode($tool->code) }},
        kategori: {
            name: {{ Js::encode($tool->kategori->name) }}
        },
        available: {{ $tool->available }},
        stock: {{ $tool->stock }}
    });
    @endforeach

    function calculateCost() {
        try {
            console.log('Calculating cost...');
            
            // Check if elements exist
            if (!toolSelect || !borrowDate || !returnDate) {
                console.error('Elements not found:', { toolSelect, borrowDate, returnDate });
                return;
            }
            
            const selectedOption = toolSelect.options[toolSelect.selectedIndex];
            console.log('Selected option:', selectedOption);
            
            if (!selectedOption || !selectedOption.value) {
                console.log('No tool selected');
                resetCalculation();
                return;
            }
            
            const price = parseFloat(selectedOption.dataset.price) || 0;
            const lateFee = parseFloat(selectedOption.dataset.lateFee) || 0;
            
            console.log('Price:', price, 'Late Fee:', lateFee);
            
            const borrowValue = borrowDate.value;
            const returnValue = returnDate.value;
            
            console.log('Dates:', { borrowValue, returnValue });
            
            if (!borrowValue || !returnValue) {
                console.log('Dates not complete');
                resetCalculation();
                return;
            }
            
            const borrow = new Date(borrowValue);
            const ret = new Date(returnValue);
            
            console.log('Date objects:', { borrow, ret });
            
            if (borrow && ret && ret >= borrow && !isNaN(borrow.getTime()) && !isNaN(ret.getTime())) {
                const days = Math.ceil((ret - borrow) / (1000 * 60 * 60 * 24)) + 1;
                const total = price * days;
                
                console.log('Calculation result:', { days, total });
                
                duration.textContent = days + ' days';
                rentalDuration.textContent = days + ' days';
                dailyRate.textContent = 'Rp ' + price.toLocaleString('id-ID');
                lateFeeRate.textContent = 'Rp ' + lateFee.toLocaleString('id-ID');
                totalCost.textContent = 'Rp ' + total.toLocaleString('id-ID');
                
                console.log('Display updated');
            } else {
                console.log('Invalid date range');
                resetCalculation();
            }
        } catch (error) {
            console.error('Calculation error:', error);
            resetCalculation();
        }
        
        // Update selected tool details
        updateSelectedToolDetails();
    }
    
    function resetCalculation() {
        duration.textContent = '0 days';
        rentalDuration.textContent = '0 days';
        dailyRate.textContent = 'Rp 0';
        lateFeeRate.textContent = 'Rp 0';
        totalCost.textContent = 'Rp 0';
    }
    
    function updateSelectedToolDetails() {
        const selectedOption = toolSelect.options[toolSelect.selectedIndex];
        const toolId = parseInt(selectedOption.value);
        
        if (toolId) {
            const selectedTool = toolData.find(tool => tool.id === toolId);
            
            if (selectedTool) {
                document.getElementById('selectedToolName').textContent = selectedTool.name;
                document.getElementById('selectedToolCode').textContent = selectedTool.code;
                document.getElementById('selectedToolCategory').textContent = selectedTool.kategori.name;
                document.getElementById('selectedToolStock').textContent = selectedTool.available + ' / ' + selectedTool.stock;
                document.getElementById('selectedToolDetails').classList.remove('hidden');
            }
        } else {
            document.getElementById('selectedToolDetails').classList.add('hidden');
        }
    }

    // Set minimum return date
    borrowDate.addEventListener('change', function() {
        console.log('Borrow date changed');
        returnDate.min = this.value;
        if (returnDate.value && returnDate.value < this.value) {
            returnDate.value = this.value;
        }
        calculateCost();
    });

    // Add input event listeners for real-time calculation
    borrowDate.addEventListener('input', function() {
        console.log('Borrow date input');
        calculateCost();
    });
    
    returnDate.addEventListener('input', function() {
        console.log('Return date input');
        calculateCost();
    });
    
    toolSelect.addEventListener('change', function() {
        console.log('Tool selection changed');
        calculateCost();
    });
    
    returnDate.addEventListener('change', function() {
        console.log('Return date changed');
        calculateCost();
    });
    
    // Add manual trigger for testing
    window.testCalculation = function() {
        console.log('Manual calculation trigger');
        calculateCost();
    };
    
    console.log('Event listeners attached');
    
    // Auto-select tool if tool_id parameter exists
    const urlParams = new URLSearchParams(window.location.search);
    const toolId = urlParams.get('tool_id');
    
    if (toolId) {
        // Select the tool
        toolSelect.value = toolId;
        
        // Trigger calculation after tool is selected
        setTimeout(() => {
            calculateCost();
        }, 100);
        
        // Scroll to form
        document.querySelector('.bg-white.shadow').scrollIntoView({ behavior: 'smooth' });
        
        // Highlight the selected tool
        toolSelect.classList.add('ring-2', 'ring-blue-500');
        setTimeout(() => {
            toolSelect.classList.remove('ring-2', 'ring-blue-500');
        }, 2000);
    }
    
    // Initial calculation on page load
    setTimeout(() => {
        calculateCost();
    }, 200);
});
</script>
@endsection
