<form class="">
                <label class="font-body text-lg lg:text-base text-gray-500">Tour date</label>
                <input class="w-full p-3 m-2 bg-[#E7DFD8] border border-gray-300 rounded-lg focus:ring-[#B87333] focus:border-blue-500" type="text" name="date" placeholder="dd-mm-yy" readonly>

                <div class="row flex justify-between items-center">
                    <label class="label font-body text-lg lg:text-base text-gray-500">Number adults x $ <span id="adultRate"><?php echo ( get_field('price') ); ?></span></label>
                    <input class="w-full p-3 m-2 bg-[#E7DFD8] border border-gray-300 rounded-lg focus:ring-[#B87333] focus:border-blue-500" type="number" id="adults" value="1" min="0" class="value">
                </div>

                <input type="text" placeholder="Name of group head">

                <div class="row flex justify-between items-center">
                    <label class="label font-body text-lg lg:text-base text-gray-500">Number children x $ <span id="childRate"><?php echo ( get_field('children_price') ); ?></span></label>
                    <input class="w-full p-3 m-2 bg-[#E7DFD8] border border-gray-300 rounded-lg focus:ring-[#B87333] focus:border-blue-500" type="number" id="children" value="0" min="0" class="value">
                </div>

                <div class="row flex justify-between items-center">
                    <label class="label font-body text-lg lg:text-base text-gray-500">Number Infant x $ <span id="infantRate">0.00</span></label>
                    <input class="w-full p-3 m-2 bg-[#E7DFD8] border border-gray-300 rounded-lg focus:ring-[#B87333] focus:border-blue-500" type="number" id="infants" value="0" min="0" class="value">
                </div>

                <div class="total lg:py-16 py-8 text-[#B87333] font-body text-2xl lg:text-xl">
                    Total Price &nbsp;&nbsp; $ <span id="total">30.00</span>
                </div>
            </form>


<script>
    const adultRate = '<?php echo ( the_field('price') ); ?>';
    const childRate = '<?php echo ( the_field('children_price') ); ?>';
    const infantRate = 0.00;

    const adultInput = document.getElementById('adults');
    const childInput = document.getElementById('children');
    const infantInput = document.getElementById('infants');
    const totalSpan = document.getElementById('total');

    function calculateTotal() {
        const adults = parseInt(adultInput.value) || 0;
        const children = parseInt(childInput.value) || 0;
        const infants = parseInt(infantInput.value) || 0;

        const total = (adults * adultRate) + (children * childRate) + (infants * infantRate);
        totalSpan.innerText = total.toFixed(2);
    }

    adultInput.addEventListener('input', calculateTotal);
    childInput.addEventListener('input', calculateTotal);
    infantInput.addEventListener('input', calculateTotal);

    // Initial calculation
    calculateTotal();
</script>