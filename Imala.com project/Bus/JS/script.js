    const decreaseBtn = document.getElementById('btn-decrease');
    const increaseBtn = document.getElementById('btn-increase');
    const passengerCountDisplay = document.getElementById('passenger-count-display');
    const passengersInput = document.getElementById('passengers');
    let passengerCount = 1;
    decreaseBtn.addEventListener('click', () => {
        passengerCount = Math.max(1, passengerCount - 1);
        passengerCountDisplay.textContent = passengerCount;
        passengersInput.value = passengerCount;
    });
    increaseBtn.addEventListener('click', () => {
        passengerCount++;
        passengerCountDisplay.textContent = passengerCount;
        passengersInput.value = passengerCount;
    });
