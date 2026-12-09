const countrySelect = document.getElementById('countrySelect');
const countryCard = document.getElementById('countryCard');
const errorMessage = document.getElementById('errorMessage');

const countryNameEl = document.getElementById('countryName');
const countryCapitalEl = document.getElementById('countryCapital');
const countryPopulationEl = document.getElementById('countryPopulation');
const countryAreaEl = document.getElementById('countryArea');
const countryRegionEl = document.getElementById('countryRegion');
const countryLanguagesEl = document.getElementById('countryLanguages');
const countryCurrenciesEl = document.getElementById('countryCurrencies');
const countryFlagEl = document.getElementById('countryFlag');

// Лаба 5: дані беремо з власного back-end API (а не з restcountries.com)
// Якщо сторінку відкрито як файл (file://) – звертаємось на http://localhost
const API_BASE = location.protocol === 'file:'
    ? 'http://localhost/mycountries/v1.1'
    : '/mycountries/v1.1';

// Список країн -> випадаючий список (value = аліас, напр. "ukraine")
async function loadAllCountries() {
    try {
        errorMessage.textContent = '';
        countrySelect.innerHTML = '<option value="">Завантаження списку країн...</option>';

        const res = await fetch(`${API_BASE}/getcountrieslist`);
        if (!res.ok) {
            throw new Error(`Помилка сервера: ${res.status}`);
        }
        const list = await res.json();

        countrySelect.innerHTML = '<option value="">-- Оберіть країну --</option>';
        list.forEach(country => {
            const option = document.createElement('option');
            option.value = country.alias;
            option.textContent = country.name;
            countrySelect.appendChild(option);
        });
    } catch (error) {
        countrySelect.innerHTML = '<option value="">Помилка завантаження</option>';
        errorMessage.textContent = `Не вдалося завантажити дані: ${error.message}`;
        console.error('Деталі помилки:', error);
    }
}

// Запит інформації про обрану країну
async function loadCountry(alias) {
    if (!alias) {
        countryCard.style.display = 'none';
        return;
    }
    try {
        errorMessage.textContent = '';
        const res = await fetch(`${API_BASE}/getcountry/${encodeURIComponent(alias)}`);
        if (!res.ok) {
            throw new Error(`Помилка сервера: ${res.status}`);
        }
        displayCountryDetails(await res.json());
    } catch (error) {
        countryCard.style.display = 'none';
        errorMessage.textContent = `Не вдалося завантажити країну: ${error.message}`;
        console.error('Деталі помилки:', error);
    }
}

function displayCountryDetails(country) {
    const name = country.name?.common || '—';

    // 1. Назва країни
    countryNameEl.textContent = name;

    // 2. Столиця
    countryCapitalEl.textContent = Array.isArray(country.capital) && country.capital.length
        ? country.capital.join(', ')
        : 'Немає столиці';

    // 3. Населення
    const pop = Number(country.population);
    countryPopulationEl.textContent = country.population != null && !isNaN(pop)
        ? pop.toLocaleString('uk-UA')
        : 'Невідомо';

    // 4. Площа
    const area = Number(country.area);
    countryAreaEl.textContent = !isNaN(area) && area > 0 ? area.toLocaleString('uk-UA') : '—';

    // 5. Регіон
    countryRegionEl.textContent = country.region || '—';

    // 6. Мови
    countryLanguagesEl.textContent = country.languages && Object.keys(country.languages).length
        ? Object.values(country.languages).join(', ')
        : '—';

    // 7. Валюти
    countryCurrenciesEl.textContent = country.currencies && Object.keys(country.currencies).length
        ? Object.values(country.currencies).map(c => `${c.name || ''} (${c.symbol || ''})`).join(', ')
        : '—';

    // 8. Прапор (через CDN jsDelivr)
    const cca2 = (country.cca2 || '').toLowerCase();
    if (cca2) {
        countryFlagEl.src = `https://cdn.jsdelivr.net/gh/lipis/flag-icons@7.2.3/flags/4x3/${cca2}.svg`;
        countryFlagEl.style.display = 'block';
    } else {
        countryFlagEl.style.display = 'none';
    }
    countryFlagEl.alt = `Прапор ${name}`;

    countryCard.style.display = 'block';
}

countrySelect.addEventListener('change', (e) => loadCountry(e.target.value));

loadAllCountries();
