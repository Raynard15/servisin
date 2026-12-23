@extends('layouts.app')
@section('title', 'Buat Work Order')
@section('content')
<h1>Buat Work Order</h1>
<form class="card" method="POST" action="{{ route('work-orders.store') }}">
    @csrf
    <label for="vehicle_mode">Kendaraan pelanggan</label>
    <select id="vehicle_mode" name="vehicle_mode" required>
        <option value="existing" @selected(old('vehicle_mode', 'existing') === 'existing')>Pilih kendaraan terdaftar</option>
        <option value="new" @selected(old('vehicle_mode') === 'new')>Daftarkan kendaraan baru</option>
    </select>
    <div id="existing-vehicle-panel">
        @php($selectedVehicle = $vehicles->firstWhere('id', (int) old('vehicle_id')))
        <label for="vehicle-search">Nomor polisi / model / pemilik</label>
        <div class="vehicle-combobox" id="vehicle-combobox">
            <input id="vehicle-search" type="search" role="combobox" aria-autocomplete="list" aria-expanded="false" aria-controls="vehicle-options" autocomplete="off" placeholder="Ketik plat nomor, model, nama pemilik, atau telepon" value="{{ $selectedVehicle ? $selectedVehicle->plate_number.' — '.$selectedVehicle->brand_model.' ('.$selectedVehicle->owner_name.')' : '' }}">
            <input id="vehicle_id" name="vehicle_id" type="hidden" value="{{ $selectedVehicle?->id }}">
            <div class="vehicle-options" id="vehicle-options" role="listbox" hidden>
                @foreach ($vehicles as $vehicle)
                    <button id="vehicle-option-{{ $vehicle->id }}" type="button" class="vehicle-option" role="option" aria-selected="{{ (string) $selectedVehicle?->id === (string) $vehicle->id ? 'true' : 'false' }}" data-value="{{ $vehicle->id }}" data-label="{{ $vehicle->plate_number }} — {{ $vehicle->brand_model }} ({{ $vehicle->owner_name }})" data-search="{{ $vehicle->plate_number }} {{ $vehicle->brand_model }} {{ $vehicle->owner_name }} {{ $vehicle->owner_phone }}">
                        <strong>{{ $vehicle->plate_number }}</strong> — {{ $vehicle->brand_model }} <span>({{ $vehicle->owner_name }})</span>
                    </button>
                @endforeach
                <div class="vehicle-options-empty" hidden>Kendaraan tidak ditemukan.</div>
            </div>
        </div>
    </div>
    <fieldset id="new-vehicle-panel" class="card" style="margin:14px 0;padding:16px" hidden>
        <legend>Data kendaraan dan pelanggan</legend>
        <label for="plate_number">Nomor polisi</label><input id="plate_number" name="plate_number" value="{{ old('plate_number') }}" maxlength="255">
        <label for="brand_model">Merek dan model</label><input id="brand_model" name="brand_model" value="{{ old('brand_model') }}" maxlength="255">
        <label for="vehicle_type">Jenis kendaraan</label><select id="vehicle_type" name="vehicle_type"><option value="motor" @selected(old('vehicle_type', 'motor') === 'motor')>Motor</option><option value="mobil" @selected(old('vehicle_type') === 'mobil')>Mobil</option></select>
        <label for="owner_name">Nama pemilik</label><input id="owner_name" name="owner_name" value="{{ old('owner_name') }}" maxlength="255">
        <label for="owner_phone">Nomor telepon (opsional)</label><input id="owner_phone" name="owner_phone" value="{{ old('owner_phone') }}" maxlength="30" inputmode="tel">
    </fieldset>
    <label for="mechanic_id">Mekanik (opsional)</label>
    <select id="mechanic_id" name="mechanic_id"><option value="">Belum ditentukan</option>@foreach ($mechanics as $mechanic)<option value="{{ $mechanic->id }}" @selected((string) old('mechanic_id') === (string) $mechanic->id)>{{ $mechanic->name }}</option>@endforeach</select>
    <label for="complaint">Keluhan pelanggan</label><textarea id="complaint" name="complaint" rows="3" style="width:100%;max-width:560px;padding:10px;border:1px solid #cbd2dd;border-radius:8px;font:inherit">{{ old('complaint') }}</textarea>
    <label for="odometer">Kilometer kendaraan (opsional)</label><input id="odometer" name="odometer" type="text" inputmode="numeric" data-number-format="integer" value="{{ old('odometer') !== null ? number_format((float) old('odometer'), 0, ',', '.') : '' }}">

    <h2 style="font-size:1.2rem;margin:26px 0 8px">Jasa dan sparepart</h2>
    <div id="item-rows">
        @foreach (old('items', [['catalog_item_id' => '', 'qty' => 1]]) as $index => $oldItem)
            <div class="item-row" style="display:flex;gap:10px;align-items:end;flex-wrap:wrap;padding:12px 0;border-bottom:1px solid #e9edf2">
                <div style="flex:1;min-width:240px"><label>Sparepart</label><select class="catalog-select" name="items[{{ $index }}][catalog_item_id]" required><option value="">Pilih sparepart</option>@foreach ($catalogItems->where('type', 'part') as $item)<option value="{{ $item->id }}" data-type="{{ $item->type }}" data-name="{{ $item->name }}" data-price="{{ $item->selling_price }}" @selected((string) ($oldItem['catalog_item_id'] ?? '') === (string) $item->id)>{{ $item->code }} — {{ $item->name }} (stok {{ number_format((int) $item->stock, 0, ',', '.') }} {{ $item->unit }}, Rp {{ number_format((float) $item->selling_price, 0, ',', '.') }})</option>@endforeach</select></div>
                <div style="width:130px"><label>Jumlah</label><input class="item-quantity" name="items[{{ $index }}][qty]" type="text" inputmode="numeric" data-number-format="integer" value="{{ number_format((float) ($oldItem['qty'] ?? 1), 0, ',', '.') }}" required></div>
                <button class="remove-row" type="button">Hapus</button>
            </div>
        @endforeach
    </div>
    <div class="actions" style="margin-top:14px"><button id="add-row" type="button">Tambah item</button></div>
    <div class="work-order-total"><span>Total sementara</span><strong id="work-order-total">Rp 0</strong></div>
    <div class="actions" style="margin-top:24px"><button class="primary" type="submit">Simpan Work Order</button><a class="button" href="{{ route('work-orders.index') }}">Kembali</a></div>
</form>
<script>
    const vehicleMode = document.getElementById('vehicle_mode');
    const existingVehiclePanel = document.getElementById('existing-vehicle-panel');
    const newVehiclePanel = document.getElementById('new-vehicle-panel');
    const vehicleId = document.getElementById('vehicle_id');
    const vehicleSearch = document.getElementById('vehicle-search');
    const vehicleOptions = document.getElementById('vehicle-options');
    const vehicleOptionButtons = [...vehicleOptions.querySelectorAll('.vehicle-option')];
    const vehicleEmpty = vehicleOptions.querySelector('.vehicle-options-empty');
    const newVehicleFields = newVehiclePanel.querySelectorAll('input, select');
    let activeVehicleOption = -1;

    function closeVehicleOptions() {
        vehicleOptions.hidden = true;
        vehicleSearch.setAttribute('aria-expanded', 'false');
        vehicleSearch.removeAttribute('aria-activedescendant');
        activeVehicleOption = -1;
    }

    function filterVehicles() {
        const term = vehicleSearch.value.trim().toLocaleLowerCase();
        let visibleCount = 0;
        vehicleOptionButtons.forEach(option => {
            const matches = option.dataset.search.toLocaleLowerCase().includes(term);
            option.hidden = !matches;
            if (matches) visibleCount++;
        });
        vehicleEmpty.hidden = visibleCount > 0;
        vehicleOptions.hidden = false;
        vehicleSearch.setAttribute('aria-expanded', 'true');
        vehicleId.value = '';
        vehicleOptionButtons.forEach(option => {
            option.setAttribute('aria-selected', 'false');
            option.classList.remove('is-active');
        });
        vehicleSearch.removeAttribute('aria-activedescendant');
        activeVehicleOption = -1;
        vehicleSearch.setCustomValidity('');
    }

    function chooseVehicle(option) {
        vehicleId.value = option.dataset.value;
        vehicleSearch.value = option.dataset.label;
        vehicleSearch.setCustomValidity('');
        vehicleOptionButtons.forEach(button => {
            button.setAttribute('aria-selected', button === option ? 'true' : 'false');
            button.classList.remove('is-active');
        });
        closeVehicleOptions();
    }

    vehicleSearch.addEventListener('focus', filterVehicles);
    vehicleSearch.addEventListener('input', filterVehicles);
    vehicleOptions.addEventListener('click', event => {
        const option = event.target.closest('.vehicle-option');
        if (option) chooseVehicle(option);
    });
    vehicleSearch.addEventListener('keydown', event => {
        const visibleOptions = vehicleOptionButtons.filter(option => !option.hidden);
        if (event.key === 'Escape') {
            closeVehicleOptions();
        } else if (event.key === 'ArrowDown' && visibleOptions.length) {
            event.preventDefault();
            activeVehicleOption = (activeVehicleOption + 1) % visibleOptions.length;
            vehicleOptionButtons.forEach(option => option.classList.remove('is-active'));
            visibleOptions[activeVehicleOption].classList.add('is-active');
            vehicleSearch.setAttribute('aria-activedescendant', visibleOptions[activeVehicleOption].id);
            visibleOptions[activeVehicleOption].scrollIntoView({ block: 'nearest' });
        } else if (event.key === 'ArrowUp' && visibleOptions.length) {
            event.preventDefault();
            activeVehicleOption = activeVehicleOption <= 0 ? visibleOptions.length - 1 : activeVehicleOption - 1;
            vehicleOptionButtons.forEach(option => option.classList.remove('is-active'));
            visibleOptions[activeVehicleOption].classList.add('is-active');
            vehicleSearch.setAttribute('aria-activedescendant', visibleOptions[activeVehicleOption].id);
            visibleOptions[activeVehicleOption].scrollIntoView({ block: 'nearest' });
        } else if (event.key === 'Enter' && activeVehicleOption >= 0) {
            event.preventDefault();
            chooseVehicle(visibleOptions[activeVehicleOption]);
        }
    });
    document.addEventListener('click', event => {
        if (!event.target.closest('#vehicle-combobox')) closeVehicleOptions();
    });

    function syncVehicleMode() {
        const creatingNew = vehicleMode.value === 'new';
        existingVehiclePanel.hidden = creatingNew;
        newVehiclePanel.hidden = !creatingNew;
        vehicleId.disabled = creatingNew;
        vehicleSearch.required = !creatingNew;
        vehicleSearch.disabled = creatingNew;
        if (creatingNew) closeVehicleOptions();
        newVehicleFields.forEach(field => {
            field.required = creatingNew && field.id !== 'owner_phone';
            field.disabled = !creatingNew;
        });
    }
    vehicleMode.addEventListener('change', syncVehicleMode);
    syncVehicleMode();
    const rows = document.getElementById('item-rows');
    const automaticServiceMap = @json($automaticServiceMap);
    let nextIndex = {{ count(old('items', [['catalog_item_id' => '', 'qty' => 1]])) }};
    const addRowButton = document.getElementById('add-row');
    function addItemRow() {
        const row = document.createElement('div');
        row.className = 'item-row';
        row.style.cssText = 'display:flex;gap:10px;align-items:end;flex-wrap:wrap;padding:12px 0;border-bottom:1px solid #e9edf2';
        row.innerHTML = `<div style="flex:1;min-width:240px"><label>Sparepart</label><select class="catalog-select" name="items[${nextIndex}][catalog_item_id]" required>${rows.querySelector('.catalog-select').innerHTML}</select></div><div style="width:130px"><label>Jumlah</label><input class="item-quantity" name="items[${nextIndex}][qty]" type="text" inputmode="numeric" data-number-format="integer" value="1" required></div><button class="remove-row" type="button">Hapus</button>`;
        rows.appendChild(row);
        nextIndex++;
        return row;
    }

    function syncAutomaticServices() {
        const selects = [...rows.querySelectorAll('.catalog-select')];
        const neededServices = new Map();
        selects.forEach(select => {
            (automaticServiceMap[select.value] ?? []).forEach(service => neededServices.set(String(service.id), service));
        });
        const automaticRows = [...rows.querySelectorAll('.item-row[data-auto-service-id]')];
        automaticRows.forEach(row => {
            if (!neededServices.has(row.dataset.autoServiceId)) row.remove();
        });

        const existingServiceIds = new Set([...rows.querySelectorAll('.item-row[data-auto-service-id]')].map(row => row.dataset.autoServiceId));
        neededServices.forEach(service => {
            if (!existingServiceIds.has(String(service.id))) createAutomaticServiceRow(service);
        });
        updateWorkOrderTotal();
    }

    function updateWorkOrderTotal() {
        let total = 0;
        rows.querySelectorAll('.catalog-select').forEach(select => {
            const quantity = Number(select.closest('.item-row').querySelector('.item-quantity').value.replace(/\D/g, '')) || 0;
            total += (Number(select.selectedOptions[0]?.dataset.price) || 0) * quantity;
        });
        rows.querySelectorAll('.item-row[data-auto-service-id]').forEach(row => {
            const unitPrice = Number(row.querySelector('[data-unit-price]')?.dataset.unitPrice) || 0;
            const quantity = Number(row.querySelector('.item-quantity').value.replace(/\D/g, '')) || 0;
            total += unitPrice * quantity;
        });
        document.getElementById('work-order-total').textContent = `Rp ${new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(total)}`;
    }

    function createAutomaticServiceRow(service) {
        const row = document.createElement('div');
        row.className = 'item-row';
        row.dataset.autoServiceId = String(service.id);
        row.style.cssText = 'display:flex;gap:10px;align-items:end;flex-wrap:wrap;padding:12px 0;border-bottom:1px solid #e9edf2';
        const serviceColumn = document.createElement('div');
        serviceColumn.style.cssText = 'flex:1;min-width:240px';
        const serviceLabel = document.createElement('label');
        serviceLabel.textContent = 'Jasa otomatis';
        const serviceId = document.createElement('input');
        serviceId.type = 'hidden';
        serviceId.name = `items[${nextIndex}][catalog_item_id]`;
        serviceId.value = service.id;
        serviceId.dataset.unitPrice = service.price;
        const serviceName = document.createElement('input');
        serviceName.type = 'text';
        serviceName.value = service.label;
        serviceName.readOnly = true;
        serviceColumn.append(serviceLabel, serviceId, serviceName);

        const quantityColumn = document.createElement('div');
        quantityColumn.style.width = '130px';
        const quantityLabel = document.createElement('label');
        quantityLabel.textContent = 'Jumlah';
        const quantity = document.createElement('input');
        quantity.name = `items[${nextIndex}][qty]`;
        quantity.type = 'text';
        quantity.inputMode = 'numeric';
        quantity.dataset.numberFormat = 'integer';
        quantity.className = 'item-quantity';
        quantity.value = '1';
        quantity.required = true;
        quantityColumn.append(quantityLabel, quantity);
        row.append(serviceColumn, quantityColumn);
        rows.appendChild(row);
        nextIndex++;
    }

    addRowButton.addEventListener('click', addItemRow);
    rows.addEventListener('change', event => {
        if (!event.target.matches('.catalog-select')) return;
        syncAutomaticServices();
    });
    rows.addEventListener('input', event => {
        if (event.target.matches('.item-quantity')) updateWorkOrderTotal();
    });
    rows.addEventListener('click', event => {
        if (event.target.matches('.remove-row') && rows.querySelectorAll('.item-row').length > 1) {
            event.target.closest('.item-row').remove();
            syncAutomaticServices();
        }
    });
    syncAutomaticServices();
</script>
@endsection
