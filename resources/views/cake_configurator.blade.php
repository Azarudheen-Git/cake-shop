<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Custom Cake Configurator</title>
     <script src="https://cdn.tailwindcss.com"></script>
   

</head>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

		
<body class="bg-gray-100 p-8">

    <div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow-md">
        
        <h1 class="text-2xl font-bold mb-6 text-gray-800">🎂 Custom Cake Order Configurator</h1>

        <!-- Flash Success Alerts -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 p-4 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        <!-- Server-side Input Validation Errors -->
        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 p-4 rounded mb-6">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error) 
                        <li>{{ $error }}</li> 
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('orders.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @csrf

            <!-- LEFT COLUMN: INTERACTIVE FORM INPUTS -->
            <div class="space-y-4">
                
                <!-- Occasion Field -->
                <div>
                    <label class="block font-semibold text-gray-700">Occasion</label>
                    <select name="occasion" class="w-full border p-2 rounded">
                        <option value="Birthday">Birthday</option>
                        <option value="Baby Shower">Baby Shower</option>
                        <option value="Wedding">Wedding</option>
                    </select>
                </div>

                <!-- Tiers and Sizes Field (Fixed Target Container) -->
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Tiers & Sizes</label>
                    <div id="tiers-container">
                        <select name="tiers[]" class="w-full border p-2 rounded tier-size-select">
                            <option value="0.5">0.5 kg</option>
                            <option value="1" selected>1 kg</option>
                            <option value="2">2 kg</option>
                        </select>
                    </div>
                </div>

                <!-- Flavor Field -->
                <div>
                    <label class="block font-semibold text-gray-700">Flavor</label>
                    <select name="flavor" class="w-full border p-2 rounded">
                        <option value="Vanilla">Vanilla</option>
                        <option value="Chocolate">Chocolate</option>
                        <option value="Red Velvet">Red Velvet</option>
                        <option value="Fruit">Fruit</option>
                    </select>
                </div>

                <!-- Dietary Restrictions Field -->
                <div>
                    <label class="block font-semibold text-gray-700">Dietary</label>
                    <select name="dietary" class="w-full border p-2 rounded">
                        <option value="None">None</option>
                        <option value="Eggless">Eggless</option>
                        <option value="Vegan">Vegan</option>
                    </select>
                </div>

                <!-- Surface Finish Field -->
                <div>
                    <label class="block font-semibold text-gray-700">Finish</label>
                    <select name="finish" class="w-full border p-2 rounded">
                        <option value="Buttercream">Buttercream</option>
                        <option value="Whipped Cream">Whipped Cream</option>
                        <option value="Fondant">Fondant</option>
                    </select>
                </div>

                <!-- Color Theme Text Field Wrapper (Fixed Target Identifier) -->
                <div id="color-theme-wrapper" style="display:none;">
                    <label class="block font-semibold text-purple-600">Color Theme *</label>
                    <input type="text" name="color_theme" class="w-full border p-2 rounded" placeholder="e.g., Pastel Pink & Gold">
                </div>

                <!-- Add-ons Input Options -->
                <div class="space-y-3 border-t pt-4">
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" name="has_message" value="1" class="rounded">
                        <span class="font-medium text-gray-700">Message on cake (+ ₹50)</span>
                    </label>
                    
                    <!-- Message Text Wrapper (Fixed Target Identifier) -->
                    <div id="message-wrapper" style="display:none;">
                        <input type="text" name="message_text" maxlength="30" class="w-full border p-2 rounded text-sm" placeholder="Custom text (Max 30 characters)">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Candles (0-50) [₹10 each]</label>
                        <input type="number" name="candles_count" value="0" min="0" max="50" class="border p-2 rounded w-24">
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: LIVE PRICING ENGINE & ORDER SUMMARY -->
            <div class="bg-gray-50 p-6 rounded-lg border flex flex-col justify-between h-fit space-y-6">
                <div>
                    <h3 class="text-xl font-bold mb-4 text-gray-700 border-b pb-2">📋 Live Summary</h3>
                    
                    <div class="border-t my-4 pt-4 space-y-2">
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal:</span> 
                            <span class="font-semibold text-gray-900">₹<span id="display-subtotal">700.00</span></span>
                        </div>
                        <div class="flex justify-between text-gray-500">
                            <span>GST (18%):</span> 
                            <span>₹<span id="display-gst">126.00</span></span>
                        </div>
                        <div class="flex justify-between text-xl font-bold border-t pt-2 text-green-600">
                            <span>Total Price:</span> 
                            <span>₹<span id="display-total">826.00</span></span>
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full bg-green-600 text-white font-bold py-3 rounded-lg hover:bg-green-700 transition shadow">
                    Confirm & Place Order
                </button>
            </div>
        </form>
    </div>
	
	    <script>
        function cakeConfigurator() {
            return {
                // Form Fields Reactive State
                occasion: 'Birthday',
                tiers: ['1'], // Default array representation for a 1kg single tier
                flavor: 'Vanilla',
                dietary: 'None',
                finish: 'Buttercream',
                colorTheme: '',
                hasMessage: false,
                candlesCount: 0,

                // Calculated Pricing Output Display Objects
                prices: { 
                    subtotal: '700.00', 
                    gst: '126.00', 
                    total: '826.00' 
                },

                /**
                 * Cascade Invalidation 1: Reset Tiers structural layout matrix on Occasion updates
                 */
                handleOccasionChange() {
                    if (this.occasion === 'Wedding') {
                        this.tiers = ['2']; // Wedding configuration mandates a minimum structural starting layer of 2kg
                    } else {
                        this.tiers = ['1']; // Standard occurrences fall back cleanly to 1kg single layer configurations
                    }
                    this.evaluateDownstreamConstraints();
                },

                /**
                 * Layout Incrementor for Wedding Orders
                 */
                addTier() { 
                    if (this.tiers.length < 4) {
                        this.tiers.push('2'); 
                    }
                },
                
                /**
                 * Layout Decrementor for Wedding Orders
                 */
                removeTier(index) { 
                    if (this.tiers.length > 1) {
                        this.tiers.splice(index, 1); 
                    }
                },
                
                /**
                 * Structural tier adjustments trigger downstream constraint mapping evaluations
                 */
                handleSizeChange() { 
                    this.evaluateDownstreamConstraints(); 
                },

                /**
                 * Cascade Invalidation 2: Reset invalid dependent parameters on Dietary lifestyle updates
                 */
                handleDietaryChange() {
                    if (this.dietary === 'Vegan') {
                        if (this.flavor === 'Red Velvet') this.flavor = 'Vanilla';
                        if (this.finish === 'Buttercream') this.finish = 'Whipped Cream';
                    }
                    this.evaluateDownstreamConstraints();
                },

                /**
                 * Structural clear routine if Fondant finish states are dropped mid-configuration
                 */
                handleFinishChange() { 
                    if (this.finish !== 'Fondant') {
                        this.colorTheme = ''; 
                    }
                },

                /**
                 * Helper evaluation to track structural single tier sizing criteria
                 */
                hasSizeForFruit() { 
                    return this.tiers.some(size => parseFloat(size) >= 2.0); 
                },

                /**
                 * Hard Domain Rules Multi-Field Downstream Validation Matrix
                 * Evaluates constraints chronologically so that late-stage selections clear safely on early-stage edits
                 */
                evaluateDownstreamConstraints() {
                    // Constraint Rule: Red Velvet flavor option is hidden and rejected for Baby Showers
                    if (this.occasion === 'Baby Shower' && this.flavor === 'Red Velvet') {
                        this.flavor = 'Vanilla';
                    }
                    
                    // Constraint Rule: Fruit profile selections require at least one structural tier sizing to be >= 2kg
                    if (this.flavor === 'Fruit' && !this.hasSizeForFruit()) {
                        this.flavor = 'Vanilla';
                    }
                    
                    // Constraint Rule: Fondant exterior surfaces are restricted to Wedding events or layer weightings >= 2kg
                    if (this.finish === 'Fondant' && this.occasion !== 'Wedding' && !this.hasSizeForFruit()) {
                        this.finish = 'Buttercream';
                    }
                },

                /**
                 * Server Authority Synchronization Engine
                 * Submits active configuration arrays to Laravel backend routing endpoints to pull precise live math totals
                 */
                async updatePrice() {
                    try {
                        let response = await fetch("{{ route('orders.calculate') }}", {
                            method: "POST",
                            headers: { 
                                "Content-Type": "application/json", 
                                "X-CSRF-TOKEN": "{{ csrf_token() }}" 
                            },
                            body: JSON.stringify({
                                occasion: this.occasion,
                                tiers: this.tiers,
                                flavor: this.flavor,
                                dietary: this.dietary,
                                finish: this.finish,
                                color_theme: this.colorTheme,
                                has_message: this.hasMessage,
                                candles_count: this.candlesCount
                            })
                        });
                        
                        if (response.ok) {
                            let data = await response.json();
                            this.prices.subtotal = data.subtotal.toFixed(2);
                            this.prices.gst = data.gst.toFixed(2);
                            this.prices.total = data.total.toFixed(2);
                        }
                    } catch (error) { 
                        console.error("Live configuration sync with Laravel Engine failed:", error); 
                    }
                }
            }
        }
    </script>
	
	    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // --- DOM Selectors ---
            const form = document.querySelector('form');
            const occasionSelect = document.querySelector('select[name="occasion"]');
            const flavorSelect = document.querySelector('select[name="flavor"]');
            const dietarySelect = document.querySelector('select[name="dietary"]');
            const finishSelect = document.querySelector('select[name="finish"]');
            const hasMessageCheckbox = document.querySelector('input[name="has_message"]');
            const messageWrapper = document.getElementById('message-wrapper'); // Ensure your template wrapper has this ID
            const colorThemeWrapper = document.getElementById('color-theme-wrapper'); // Ensure your template wrapper has this ID
            const candlesInput = document.querySelector('input[name="candles_count"]');
            const tiersContainer = document.getElementById('tiers-container'); // Container wrapping tier selection elements

            // --- Price Display Elements ---
            const subtotalDisplay = document.getElementById('display-subtotal');
            const gstDisplay = document.getElementById('display-gst');
            const totalDisplay = document.getElementById('display-total');

            // =========================================================================
            // 1. NATIVE ONCHANGE BINDINGS & CASCADE CASCADE HANDLERS
            // =========================================================================

            // CASCADE 1: Fired when 'Occasion' changes.
            occasionSelect.addEventListener('change', function () {
                if (occasionSelect.value === 'Wedding') {
                    // Re-render multi-tier DOM elements with initial default weight configuration
                    tiersContainer.innerHTML = `
                        <div class="space-y-2" id="wedding-tiers-list">
                            <button type="button" id="btn-add-tier" class="bg-blue-500 text-white px-3 py-1 text-sm rounded hover:bg-blue-600 transition">+ Add Tier</button>
                            <div class="flex items-center space-x-2 tier-row">
                                <span class="text-sm font-medium text-gray-600">Tier 1:</span>
                                <select name="tiers[0]" class="border p-1 rounded tier-size-select">
                                    <option value="2">2 kg</option>
                                    <option value="3">3 kg</option>
                                    <option value="5">5 kg</option>
                                </select>
                            </div>
                        </div>
                    `;
                    bindWeddingTierButtons();
                } else {
                    // Fallback configuration layout reset for generic single tier selections
                    tiersContainer.innerHTML = `
                        <select name="tiers[]" class="w-full border p-2 rounded tier-size-select">
                            <option value="0.5" ${occasionSelect.value === 'Birthday' ? '' : 'style="display:none;"'}>0.5 kg</option>
                            <option value="1" selected>1 kg</option>
                            <option value="2">2 kg</option>
                        </select>
                    `;
                }
                
                // Re-bind change events to dynamically generated tier selector nodes
                bindTierSizeChangeEvents();
                evaluateDownstreamConstraints();
            });

            // CASCADE 2: Fired when 'Dietary' parameters mutate.
            dietarySelect.addEventListener('change', function () {
                if (dietarySelect.value === 'Vegan') {
                    if (flavorSelect.value === 'Red Velvet') flavorSelect.value = 'Vanilla';
                    if (finishSelect.value === 'Buttercream') finishSelect.value = 'Whipped Cream';
                }
                evaluateDownstreamConstraints();
            });

            // Fired when 'Finish' selection shifts.
            finishSelect.addEventListener('change', function () {
                if (finishSelect.value === 'Fondant') {
                    colorThemeWrapper.style.display = 'block';
                } else {
                    colorThemeWrapper.style.display = 'none';
                    const colorInput = colorThemeWrapper.querySelector('input[name="color_theme"]');
                    if (colorInput) colorInput.value = '';
                }
                evaluateDownstreamConstraints();
            });

            // Fired when Add-on values shift.
            hasMessageCheckbox.addEventListener('change', function () {
                messageWrapper.style.display = hasMessageCheckbox.checked ? 'block' : 'none';
                updatePrice();
            });

            candlesInput.addEventListener('change', updatePrice);

            // =========================================================================
            // 2. DOM EVENT ROUTINES & CONSTRAINTS MATRIX
            // =========================================================================

            function bindTierSizeChangeEvents() {
                document.querySelectorAll('.tier-size-select').forEach(element => {
                    element.removeEventListener('change', evaluateDownstreamConstraints);
                    element.addEventListener('change', evaluateDownstreamConstraints);
                });
            }

            function bindWeddingTierButtons() {
                const addBtn = document.getElementById('btn-add-tier');
                if (addBtn) {
                    addBtn.addEventListener('click', function () {
                        const currentRows = document.querySelectorAll('.tier-row');
                        if (currentRows.length < 4) {
                            const index = currentRows.length;
                            const newRow = document.createElement('div');
                            newRow.className = 'flex items-center space-x-2 tier-row mt-2';
                            newRow.innerHTML = `
                                <span class="text-sm font-medium text-gray-600">Tier ${index + 1}:</span>
                                <select name="tiers[${index}]" class="border p-1 rounded tier-size-select">
                                    <option value="2">2 kg</option>
                                    <option value="3">3 kg</option>
                                    <option value="5">5 kg</option>
                                </select>
                                <button type="button" class="text-red-500 hover:text-red-700 ml-2 btn-remove-tier">Remove</button>
                            `;
                            document.getElementById('wedding-tiers-list').appendChild(newRow);
                            
                            newRow.querySelector('.btn-remove-tier').addEventListener('click', function () {
                                newRow.remove();
                                reindexWeddingTiers();
                                evaluateDownstreamConstraints();
                            });

                            bindTierSizeChangeEvents();
                            evaluateDownstreamConstraints();
                        }
                    });
                }
            }

            function reindexWeddingTiers() {
                document.querySelectorAll('.tier-row').forEach((row, idx) => {
                    row.querySelector('span').textContent = `Tier ${idx + 1}:`;
                    row.querySelector('select').setAttribute('name', `tiers[${idx}]`);
                });
            }

            function getActiveTiersArray() {
                return Array.from(document.querySelectorAll('.tier-size-select')).map(sel => sel.value);
            }

            function hasSizeForFruit() {
                return getActiveTiersArray().some(size => parseFloat(size) >= 2.0);
            }

            
            function evaluateDownstreamConstraints() {
				
                const occasion = occasionSelect.value;
                const flavor = flavorSelect.value;
                const dietary = dietarySelect.value;
                const finish = finishSelect.value;

               
                Array.from(flavorSelect.options).forEach(opt => {
                    if (opt.value === 'Red Velvet') opt.style.display = (occasion === 'Baby Shower' || dietary === 'Vegan') ? 'none' : 'block';
                    if (opt.value === 'Fruit') opt.style.display = hasSizeForFruit() ? 'block' : 'none';
                });

                Array.from(finishSelect.options).forEach(opt => {
                    if (opt.value === 'Buttercream') opt.style.display = (dietary === 'Vegan') ? 'none' : 'block';
                    if (opt.value === 'Fondant') opt.style.display = (occasion === 'Wedding' || hasSizeForFruit()) ? 'block' : 'none';
                });

                // Domain Rule Reset Execution Checkpoints
                if (occasion === 'Baby Shower' && flavorSelect.value === 'Red Velvet') flavorSelect.value = 'Vanilla';
                if (flavorSelect.value === 'Fruit' && !hasSizeForFruit()) flavorSelect.value = 'Vanilla';
                if (finishSelect.value === 'Fondant' && occasion !== 'Wedding' && !hasSizeForFruit()) finishSelect.value = 'Buttercream';

                updatePrice();
            }

            // =========================================================================
            // 3. SERVER ASYNC INTEGRATION
            // =========================================================================

            async function updatePrice() {
                const colorInput = document.querySelector('input[name="color_theme"]');
				const messageInput = document.querySelector('input[name="message_text"]');
				const payload = 
				{occasion: occasionSelect.value,
				tiers: getActiveTiersArray(),
				flavor: flavorSelect.value,
				dietary: dietarySelect.value,
				finish: finishSelect.value,
				color_theme: colorInput ? colorInput.value : '',
				has_message: hasMessageCheckbox.checked,
				message_text: messageInput ? messageInput.value : '',
				candles_count: parseInt(candlesInput.value) || 0};
				try {
					let response = await fetch("{{ route('orders.calculate') }}", 
					{
						method: "POST",
						headers: {
							"Content-Type": "application/json",
							"X-CSRF-TOKEN": "{{ csrf_token() }}"
							},
						body: JSON.stringify(payload)}
					);
					
					if (response.ok) 
					{
						let data = await response.json();
						subtotalDisplay.textContent = data.subtotal.toFixed(2);
						gstDisplay.textContent = data.gst.toFixed(2);
						totalDisplay.textContent = data.total.toFixed(2);
						}
					} 
				catch (error) 
				{
					console.error("Pricing schema async synchronization crashed:", error);
				}
			}
		});
		
			
			</script>
			</body>
			</html>