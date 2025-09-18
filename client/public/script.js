document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('phoneForm');
    const phoneInput = document.getElementById('phone');
    const output = document.getElementById('output');
    const submitBtn = document.getElementById('submitBtn');

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        output.textContent = '';
        output.className = 'output';

        const phone = phoneInput.value.trim();
        if (!phone) {
            output.classList.add('error');
            output.textContent = 'Введите номер телефона';
            return;
        }

        submitBtn.disabled = true;
        submitBtn.textContent = 'Секундочу';

        try {

            const res = await fetch(API_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ phone }),
                credentials: 'include' // тетсим куки
            });


            if (!res.ok) {

                let text = await res.text();
                try {
                    const json = JSON.parse(text);
                    throw new Error(json.error || res.statusText || 'Error');
                } catch (err) {
                    throw new Error(res.status + ' ' + res.statusText + ' — ' + text);
                }
            }

            const data = await res.json();

            if (data.success) {
                output.classList.add('ok');
                output.innerHTML = `<strong>Номер корректен</strong><br>E.164: ${data.e164 || '-'}<br>Страна: ${data.country?.name || data.country || 'не определена'} ${data.country?.code ? '('+data.country.code+')' : ''}`;
            } else {
                output.classList.add('error');
                output.textContent = data.error || 'Неверный номер';
            }
        } catch (err) {
            output.classList.add('error');
            output.textContent = 'Ошибка запроса: ' + err.message;
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Проверить';
        }
    });
});
