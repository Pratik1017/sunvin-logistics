<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Driver;
use App\Models\Hub;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class OperationsController extends Controller
{
    public function accessManagement()
    {
        return view('admin.access_management', [
            'drivers' => Driver::with('user')->latest()->take(8)->get(),
            'warehouseLogins' => User::where('role', 'hub_manager')->latest()->take(8)->get(),
            'operationsManagers' => User::where('role', 'operations_manager')->latest()->take(8)->get(),
        ]);
    }

    public function storeDriverAccount(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'employee_code' => 'required|string|max:40|unique:drivers,employee_code',
            'license_number' => 'required|string|max:60|unique:drivers,license_number',
            'license_expiry' => 'required|date',
            'vehicle_type' => 'nullable|string|max:60',
            'rating' => 'nullable|numeric|min:1|max:5',
            'password' => 'nullable|string|min:8|max:100',
        ]);

        $plainPassword = $validated['password'] ?? Str::upper(Str::random(10));

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make($plainPassword),
            'role' => 'driver',
            'is_active' => true,
        ]);

        Driver::create([
            'user_id' => $user->id,
            'employee_code' => $validated['employee_code'],
            'license_number' => $validated['license_number'],
            'license_expiry' => $validated['license_expiry'],
            'vehicle_type' => $validated['vehicle_type'] ?? null,
            'rating' => $validated['rating'] ?? 5,
        ]);

        return redirect()->route('admin.access_management')
            ->with('success', 'Driver account created successfully.')
            ->with('created_credentials', [
                'label' => 'Driver Login',
                'name' => $user->name,
                'email' => $user->email,
                'password' => $plainPassword,
            ]);
    }

    public function storeWarehouseLoginAccount(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'password' => 'nullable|string|min:8|max:100',
        ]);

        $plainPassword = $validated['password'] ?? Str::upper(Str::random(10));

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make($plainPassword),
            'role' => 'hub_manager',
            'is_active' => true,
        ]);

        return redirect()->route('admin.access_management')
            ->with('success', 'Warehouse login account created successfully.')
            ->with('created_credentials', [
                'label' => 'Warehouse Login',
                'name' => $user->name,
                'email' => $user->email,
                'password' => $plainPassword,
            ]);
    }

    public function storeOperationsManagerAccount(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'password' => 'nullable|string|min:8|max:100',
        ]);

        $plainPassword = $validated['password'] ?? Str::upper(Str::random(10));

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make($plainPassword),
            'role' => 'operations_manager',
            'is_active' => true,
        ]);

        return redirect()->route('admin.access_management')
            ->with('success', 'Operations manager account created successfully.')
            ->with('created_credentials', [
                'label' => 'Operations Manager Login',
                'name' => $user->name,
                'email' => $user->email,
                'password' => $plainPassword,
            ]);
    }

    public function driversIndex()
    {
        return view('admin.drivers', ['drivers' => Driver::with('user')->latest()->paginate(12)]);
    }

    public function driversCreate()
    {
        return view('admin.drivers_create');
    }

    public function driversStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'employee_code' => 'required|string|max:40|unique:drivers,employee_code',
            'license_number' => 'required|string|max:60|unique:drivers,license_number',
            'license_expiry' => 'required|date',
            'vehicle_type' => 'nullable|string|max:60',
            'rating' => 'nullable|numeric|min:1|max:5',
            'password' => 'nullable|string|min:8|max:100',
        ]);

        $plainPassword = $validated['password'] ?? Str::upper(Str::random(10));

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make($plainPassword),
            'role' => 'driver',
            'is_active' => true,
        ]);

        Driver::create([
            'user_id' => $user->id,
            'employee_code' => $validated['employee_code'],
            'license_number' => $validated['license_number'],
            'license_expiry' => $validated['license_expiry'],
            'vehicle_type' => $validated['vehicle_type'] ?? null,
            'rating' => $validated['rating'] ?? 5,
        ]);

        return redirect()->route('admin.drivers')
            ->with('success', 'Driver created successfully.')
            ->with('created_credentials', [
                'label' => 'Driver Login',
                'name' => $user->name,
                'email' => $user->email,
                'password' => $plainPassword,
            ]);
    }

    public function driversEdit(Driver $driver)
    {
        return view('admin.drivers_edit', ['driver' => $driver->load('user')]);
    }

    public function driversUpdate(Request $request, Driver $driver)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:users,email,' . $driver->user_id,
            'phone' => 'required|string|max:20',
            'employee_code' => 'required|string|max:40|unique:drivers,employee_code,' . $driver->id,
            'license_number' => 'required|string|max:60|unique:drivers,license_number,' . $driver->id,
            'license_expiry' => 'required|date',
            'vehicle_type' => 'nullable|string|max:60',
            'rating' => 'nullable|numeric|min:1|max:5',
        ]);

        $driver->user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
        ]);

        $driver->update([
            'employee_code' => $validated['employee_code'],
            'license_number' => $validated['license_number'],
            'license_expiry' => $validated['license_expiry'],
            'vehicle_type' => $validated['vehicle_type'] ?? null,
            'rating' => $validated['rating'] ?? 5,
        ]);

        return redirect()->route('admin.drivers')->with('success', 'Driver updated successfully.');
    }

    public function driversDestroy(Driver $driver)
    {
        $driver->user?->delete();

        return back()->with('success', 'Driver deleted successfully.');
    }

    public function vehiclesIndex()
    {
        return view('admin.vehicles', ['vehicles' => Vehicle::with('driver.user')->latest()->paginate(12)]);
    }

    public function vehiclesCreate()
    {
        return view('admin.vehicles_create', ['drivers' => Driver::with('user')->orderBy('id', 'desc')->get()]);
    }

    public function vehiclesStore(Request $request)
    {
        $validated = $request->validate([
            'driver_id' => 'nullable|exists:drivers,id',
            'registration_number' => 'required|string|max:40|unique:vehicles,registration_number',
            'type' => 'required|string|max:60',
            'model' => 'nullable|string|max:80',
            'capacity_kg' => 'required|numeric|min:1',
            'status' => 'required|in:available,in_use,maintenance',
        ]);

        Vehicle::create($validated);

        return redirect()->route('admin.vehicles')->with('success', 'Vehicle created successfully.');
    }

    public function vehiclesEdit(Vehicle $vehicle)
    {
        return view('admin.vehicles_edit', [
            'vehicle' => $vehicle,
            'drivers' => Driver::with('user')->orderBy('id', 'desc')->get(),
        ]);
    }

    public function vehiclesUpdate(Request $request, Vehicle $vehicle)
    {
        $validated = $request->validate([
            'driver_id' => 'nullable|exists:drivers,id',
            'registration_number' => 'required|string|max:40|unique:vehicles,registration_number,' . $vehicle->id,
            'type' => 'required|string|max:60',
            'model' => 'nullable|string|max:80',
            'capacity_kg' => 'required|numeric|min:1',
            'status' => 'required|in:available,in_use,maintenance',
        ]);

        $vehicle->update($validated);

        return redirect()->route('admin.vehicles')->with('success', 'Vehicle updated successfully.');
    }

    public function vehiclesDestroy(Vehicle $vehicle)
    {
        $vehicle->delete();
        return back()->with('success', 'Vehicle deleted successfully.');
    }

    public function hubsIndex()
    {
        return view('admin.hubs', ['hubs' => Hub::latest()->paginate(12)]);
    }

    public function hubsCreate()
    {
        return view('admin.hubs_create');
    }

    public function hubsStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'city_code' => 'required|string|size:3|unique:hubs,city_code',
            'city' => 'required|string|max:120',
            'state' => 'required|string|max:120',
            'address' => 'required|string|max:500',
            'contact_number' => 'nullable|string|max:20',
        ]);

        $validated['city_code'] = strtoupper($validated['city_code']);
        Hub::create($validated);

        return redirect()->route('admin.hubs')->with('success', 'Hub created successfully.');
    }

    public function hubsEdit(Hub $hub)
    {
        return view('admin.hubs_edit', ['hub' => $hub]);
    }

    public function hubsUpdate(Request $request, Hub $hub)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'city_code' => 'required|string|size:3|unique:hubs,city_code,' . $hub->id,
            'city' => 'required|string|max:120',
            'state' => 'required|string|max:120',
            'address' => 'required|string|max:500',
            'contact_number' => 'nullable|string|max:20',
        ]);

        $validated['city_code'] = strtoupper($validated['city_code']);
        $hub->update($validated);

        return redirect()->route('admin.hubs')->with('success', 'Hub updated successfully.');
    }

    public function hubsDestroy(Hub $hub)
    {
        $hub->delete();
        return back()->with('success', 'Hub deleted successfully.');
    }

    public function warehousesIndex()
    {
        return view('admin.warehouses', ['warehouses' => Warehouse::with('hub')->latest()->paginate(12)]);
    }

    public function warehousesCreate()
    {
        return view('admin.warehouses_create', ['hubs' => Hub::orderBy('city')->get()]);
    }

    public function warehousesStore(Request $request)
    {
        $validated = $request->validate([
            'hub_id' => 'required|exists:hubs,id',
            'name' => 'required|string|max:120',
            'code' => 'required|string|max:50|unique:warehouses,code',
            'capacity' => 'required|integer|min:0',
            'current_load' => 'required|integer|min:0',
        ]);

        Warehouse::create($validated);

        return redirect()->route('admin.warehouses')->with('success', 'Warehouse created successfully.');
    }

    public function warehousesEdit(Warehouse $warehouse)
    {
        return view('admin.warehouses_edit', [
            'warehouse' => $warehouse,
            'hubs' => Hub::orderBy('city')->get(),
        ]);
    }

    public function warehousesUpdate(Request $request, Warehouse $warehouse)
    {
        $validated = $request->validate([
            'hub_id' => 'required|exists:hubs,id',
            'name' => 'required|string|max:120',
            'code' => 'required|string|max:50|unique:warehouses,code,' . $warehouse->id,
            'capacity' => 'required|integer|min:0',
            'current_load' => 'required|integer|min:0',
        ]);

        $warehouse->update($validated);

        return redirect()->route('admin.warehouses')->with('success', 'Warehouse updated successfully.');
    }

    public function warehousesDestroy(Warehouse $warehouse)
    {
        $warehouse->delete();
        return back()->with('success', 'Warehouse deleted successfully.');
    }

    public function customersIndex()
    {
        return view('admin.customers', ['customers' => Customer::with('user')->latest()->paginate(12)]);
    }

    public function customersCreate()
    {
        return view('admin.customers_create');
    }

    public function customersStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'company_name' => 'nullable|string|max:160',
            'gst_number' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:500',
            'billing_type' => 'required|in:prepaid,cod,corporate_credit',
            'credit_limit' => 'required|numeric|min:0',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make('password'),
            'role' => 'customer',
            'is_active' => true,
        ]);

        Customer::create([
            'user_id' => $user->id,
            'company_name' => $validated['company_name'] ?? null,
            'gst_number' => $validated['gst_number'] ?? null,
            'address' => $validated['address'] ?? null,
            'billing_type' => $validated['billing_type'],
            'credit_limit' => $validated['credit_limit'],
        ]);

        return redirect()->route('admin.customers')->with('success', 'Customer created successfully.');
    }

    public function customersEdit(Customer $customer)
    {
        return view('admin.customers_edit', ['customer' => $customer->load('user')]);
    }

    public function customersUpdate(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:users,email,' . $customer->user_id,
            'phone' => 'required|string|max:20',
            'company_name' => 'nullable|string|max:160',
            'gst_number' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:500',
            'billing_type' => 'required|in:prepaid,cod,corporate_credit',
            'credit_limit' => 'required|numeric|min:0',
        ]);

        $customer->user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
        ]);

        $customer->update([
            'company_name' => $validated['company_name'] ?? null,
            'gst_number' => $validated['gst_number'] ?? null,
            'address' => $validated['address'] ?? null,
            'billing_type' => $validated['billing_type'],
            'credit_limit' => $validated['credit_limit'],
        ]);

        return redirect()->route('admin.customers')->with('success', 'Customer updated successfully.');
    }

    public function customersDestroy(Customer $customer)
    {
        $customer->user?->delete();
        return back()->with('success', 'Customer deleted successfully.');
    }
}
