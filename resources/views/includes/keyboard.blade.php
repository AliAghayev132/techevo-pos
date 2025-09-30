<style>
    .keyboard {
        display: none;
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        background-color: #f1f1f1;
        border-top: 1px solid #ccc;
        padding: 10px;
        flex-wrap: wrap;
        z-index: 999999;
    }

    .keyboard .key {
        width: 20%;
        padding: 15px;
        margin: 5px;
        text-align: center;
        background-color: #fff;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 20px;
        cursor: pointer;
    }

    .keyboard .key:active {
        background-color: #ddd;
    }
</style>
<input type="number" class="form-control" placeholder="Click to type..." inputmode="decimal">
<div id="custom-keyboard" class="keyboard">
    <button class="key">1</button>
    <button class="key">2</button>
    <button class="key">3</button>
    <button class="key">4</button>
    <button class="key">5</button>
    <button class="key">6</button>
    <button class="key">7</button>
    <button class="key">8</button>
    <button class="key">9</button>
    <button class="key">0</button>
    <button class="key">.</button>
    <button class="key">,</button>
    <button class="key">C</button>
    <button class="key">AC</button>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        var $currentInput = null;

        $('.form-control').focus(function () {
            $currentInput = $(this);
            $('#custom-keyboard').show();
        });

        $('.keyboard').on('mousedown', function (event) {
            event.preventDefault(); // Prevent focus out event when clicking on keyboard
        });

        $('.keyboard .key').click(function () {
            if ($currentInput !== null) {
                var key = $(this).html();
                var inputVal = $currentInput.val();

                if (key === 'C') {
                    $currentInput.val(inputVal.slice(0, -1));
                } else if (key === 'AC') {
                    $currentInput.val('');
                } else {
                    // Check if the input is of type number and the key is not a number
                    if ($currentInput.attr('type') === 'number' && isNaN(key) && key !== '.' && key !== ',') {
                        return; // Do nothing if the key is not a number or special character
                    }
                    $currentInput.val(inputVal + key);
                }
            }
        });

        $(document).on('mousedown', function (event) {
            if (!$(event.target).closest('.form-control, .keyboard').length) {
                $('#custom-keyboard').hide();
            }
        });
    });
</script>
