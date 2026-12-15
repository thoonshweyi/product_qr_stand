@extends('layouts.dashboard')

@section('css')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/style.css">
@endsection

@section('content')
@php
$minimumOnlineDate = now()->startOfMonth()->toDateString();
$canEditDefault = request()->user()->can('editDefault', $product) ?? false;
@endphp
<div id="product-edit-page" class="min-h-screen">
    <div class="border-b border-gray-200 bg-white px-4 py-5 dark:border-gray-700 dark:bg-gray-800 sm:px-6">
        <nav class="mb-4 flex" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 text-sm font-medium md:space-x-2">
                <li class="inline-flex items-center">
                    <a href="{{ route('dashboards.index') }}" class="inline-flex items-center text-gray-700 hover:text-primary-600 dark:text-gray-300 dark:hover:text-white">
                        <svg class="mr-2.5 h-5 w-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 011-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                        </svg>
                        Home
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                        </svg>
                        <a href="{{ route('products.index') }}" class="ml-1 text-gray-700 hover:text-primary-600 dark:text-gray-300 dark:hover:text-white md:ml-2">Products</a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                        </svg>
                        <span class="ml-1 text-gray-500 dark:text-gray-400 md:ml-2">Edit</span>
                    </div>
                </li>
            </ol>
        </nav>

        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <div class="mb-2 flex flex-wrap items-center gap-2">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Edit product</h1>
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Update product details, images and product specifications.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('products.print-preview', $product) }}" target="_blank" rel="noopener" title="Preview saved product details" class="inline-flex w-fit items-center rounded-lg bg-primary-700 px-4 py-2 text-sm font-medium text-white hover:bg-primary-800 focus:outline-none focus:ring-4 focus:ring-primary-300 dark:focus:ring-primary-800">
                    <i class="fas fa-print mr-2" aria-hidden="true"></i>
                    Print preview
                </a>
                <a href="{{ route('products.index') }}" class="inline-flex w-fit items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 focus:outline-none focus:ring-4 focus:ring-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700 dark:focus:ring-gray-700">
                    <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Back to products
                </a>
            </div>
        </div>
    </div>

    @if ($errors->any())
        <div class="mx-auto mt-6 w-full max-w-screen-2xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700 dark:border-red-900 dark:bg-red-900/20 dark:text-red-300">
                <p class="font-semibold">Please check the form and try again.</p>
                <ul class="mt-2 list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    @if (session('success'))
        <div class="mx-auto mt-6 w-full max-w-screen-2xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm font-medium text-green-700 dark:border-green-900 dark:bg-green-900/20 dark:text-green-300">
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if ($canWorkflowAction && $currentWorkflowStep)
        <form id="workflow-action-form" action="{{ route('products.workflow.action', $product) }}" method="POST" class="hidden">
            @csrf
            <input type="hidden" name="return_url" value="{{ url()->previous() }}">
        </form>
    @endif

    <form id="product-edit-form" action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf
        @method('PUT')

        <div class="mx-auto grid w-full max-w-screen-2xl gap-6 p-4 sm:p-6 lg:grid-cols-12 lg:p-8">
            <div class="space-y-6 lg:col-span-8">
                <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <div class="flex items-start justify-between gap-4 border-b border-gray-200 px-5 py-4 dark:border-gray-700 sm:px-6">
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Basic information</h2>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Fields marked with an asterisk are required.</p>
                        </div>
                        <span class="flex h-8 w-8 flex-none items-center justify-center rounded-full bg-primary-100 text-sm font-bold text-primary-700 dark:bg-primary-900/40 dark:text-primary-300">1</span>
                    </div>

                    <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-6 lg:grid-cols-6">

                        @php
                            $workflowSlug = strtolower($selectedWorkflow?->slug ?? '');
                            $workflowHasStand = str_contains($workflowSlug, 'stand');
                            $workflowHasOnline = str_contains($workflowSlug, 'online');
                            $workflowIsStandOnly = $workflowSlug === 'stand-only';
                        @endphp
                        <div class="order-last sm:col-span-2 lg:col-span-6">
                            <div class="rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 dark:border-gray-700 dark:bg-gray-700/30 sm:flex sm:items-center sm:gap-5">
                                <div class="mb-3 min-w-40 sm:mb-0">
                                    <div class="flex items-center gap-2">
                                        <p class="text-sm font-semibold text-gray-900 dark:text-white">Workflow <span class="text-red-600">*</span></p>
                                    </div>
                                    <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Select one workflow</p>
                                </div>
                                <div class="flex flex-1 flex-wrap gap-2">
                                @forelse ($workflows as $workflow)
                                    @php
                                        $optionSlug = strtolower($workflow->slug);
                                        $optionHasStand = str_contains($optionSlug, 'stand');
                                        $optionHasOnline = str_contains($optionSlug, 'online');
                                    @endphp
                                    <label class="workflow-preview-card relative inline-flex cursor-pointer items-center gap-2 rounded-full border border-blue-200 bg-blue-50 px-3 py-2 shadow-sm transition hover:-translate-y-0.5 hover:border-blue-400 hover:shadow-md dark:border-blue-800 dark:bg-blue-900/30">
                                        <input type="radio" name="workflow_preview_id" value="{{ $workflow->id }}" data-slug="{{ $workflow->slug }}" class="workflow-preview-radio peer sr-only" @checked($selectedWorkflow?->id === $workflow->id)>
                                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-blue-100 text-blue-600 transition peer-checked:bg-white/20 peer-checked:text-white dark:bg-blue-900/60 dark:text-blue-300">
                                            @if ($optionHasStand && $optionHasOnline)
                                                <span class="inline-flex items-center gap-0.5">
                                                    <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3h8v8H3V3Zm2 2v4h4V5H5Zm8-2h8v8h-8V3Zm2 2v4h4V5h-4ZM3 13h8v8H3v-8Zm2 2v4h4v-4H5Zm8-2h3v3h-3v-3Zm5 0h3v5h-2v3h-3v-3h2v-5Zm-5 5h3v3h-3v-3Z"/></svg>
                                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h2l2.4 10.1a2 2 0 0 0 2 1.5h7.8a2 2 0 0 0 1.9-1.4L21 8H7m3 11.5h.01m7 0h.01"/></svg>
                                                </span>
                                            @elseif ($optionHasStand)
                                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3h8v8H3V3Zm2 2v4h4V5H5Zm8-2h8v8h-8V3Zm2 2v4h4V5h-4ZM3 13h8v8H3v-8Zm2 2v4h4v-4H5Zm8-2h3v3h-3v-3Zm5 0h3v5h-2v3h-3v-3h2v-5Zm-5 5h3v3h-3v-3Z"/></svg>
                                            @elseif ($optionHasOnline)
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h2l2.4 10.1a2 2 0 0 0 2 1.5h7.8a2 2 0 0 0 1.9-1.4L21 8H7m3 11.5h.01m7 0h.01"/></svg>
                                            @else
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M3 11.5V6a3 3 0 0 1 3-3h5.5a2 2 0 0 1 1.414.586l7.5 7.5a2 2 0 0 1 0 2.828l-6.5 6.5a2 2 0 0 1-2.828 0l-7.5-7.5A2 2 0 0 1 3 11.5Z"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm font-semibold text-blue-800 transition peer-checked:text-white dark:text-blue-200">{{ $workflow->name }}</span>
                                    </label>
                                @empty
                                    <span class="rounded-full bg-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-600 dark:bg-gray-700 dark:text-gray-300">Not assigned</span>
                                @endforelse
                                </div>
                            </div>
                        </div>

                        <div id="online-date-field" class="order-last {{ $workflowHasOnline ? '' : 'hidden' }} lg:col-span-3">
                            <label for="online_date" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Online Date <span class="text-red-600">*</span></label>
                            <div class="relative">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-blue-500">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 2v3m8-3v3M3 9h18M5 4h14a2 2 0 0 1 2 2v14H3V6a2 2 0 0 1 2-2Z"/></svg>
                                </div>
                                <input type="text" name="online_date" id="online_date" value="{{ old('online_date', $product->online_date?->format('Y-m-d')) }}" min="{{ $minimumOnlineDate }}" autocomplete="off" class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 pl-10 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" placeholder="Choose month and year" @required($workflowHasOnline)>
                            </div>
                            <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">The first day of the selected month will be saved.</p>
                        </div>

                        <div class="lg:col-span-2">
                            <div class="mb-2 flex min-h-5 items-center justify-between gap-2">
                                <label for="product_code" class="block text-sm font-medium text-gray-900 dark:text-white">Product code <span class="text-red-600">*</span></label>
                                @php
                                    $productStage = strtolower($product->stage ?: 'ongoing');
                                    $stageLabel = ucfirst(str_replace(['_', '-'], ' ', $productStage));
                                    $stageClasses = match ($productStage) {
                                        'finished', 'completed' => 'bg-green-100 text-green-700 ring-green-200 dark:bg-green-900/40 dark:text-green-300 dark:ring-green-800',
                                        'exported' => 'bg-sky-100 text-sky-700 ring-sky-200 dark:bg-sky-900/40 dark:text-sky-300 dark:ring-sky-800',
                                        'checked' => 'bg-yellow-100 text-yellow-800 ring-yellow-200 dark:bg-yellow-900/40 dark:text-yellow-300 dark:ring-yellow-800',
                                        default => 'bg-blue-100 text-blue-700 ring-blue-200 dark:bg-blue-900/40 dark:text-blue-300 dark:ring-blue-800',
                                    };
                                    $stageDotClasses = match ($productStage) {
                                        'finished', 'completed' => 'bg-green-500',
                                        'exported' => 'bg-sky-500',
                                        'checked' => 'bg-yellow-500',
                                        default => 'bg-blue-500',
                                    };
                                @endphp
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold ring-1 ring-inset {{ $stageClasses }}" title="Current product stage">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $stageDotClasses }}"></span>
                                    {{ $stageLabel }}
                                </span>
                            </div>
                            <input type="search" name="product_code" id="product_code" value="{{ old('product_code', $product->product_code) }}" required class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" placeholder="e.g. 2000000602110" readonly>
                            <!-- <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">Keep leading zeros in the product code.</p> -->
                        </div>

                        <div class="lg:col-span-2">
                            <label for="status" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Status <span class="text-red-600">*</span></label>
                            <select name="status_id" id="status" required class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                <option value="">Choose status</option>
                                @foreach ($statuses as $status)
                                    <option value="{{ $status->id }}" @selected((string) old('status_id', $product->status_id) === (string) $status->id)>{{ $status->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="lg:col-span-2">
                            <label for="name" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Name <span class="text-red-600">*</span></label>
                            <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" required class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" placeholder="Enter product display name">
                        </div>

                        <div class="sm:col-span-2 lg:col-span-6">
                            <label for="product_name" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Product Full Name <span class="text-red-600">*</span></label>
                            <input type="text" name="product_name" id="product_name" value="{{ old('product_name', $product->product_name) }}" required class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" placeholder="Enter a clear product name" readonly>
                        </div>

                        <div class="lg:col-span-3">
                            <label for="brand" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Brand <span class="text-red-600">*</span></label>
                            <input type="text" name="brand" id="brand" list="brand-options" value="{{ old('brand', $product->brand) }}" required class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" placeholder="Enter brand name" readonly>
                            <datalist id="brand-options">
                                @foreach ($brands as $brand)
                                    <option value="{{ $brand }}"></option>
                                @endforeach
                            </datalist>
                        </div>

                        <div class="lg:col-span-3">
                            <label for="model" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Model <span class="text-red-600">*</span></label>
                            <input type="text" name="model" id="model" value="{{ old('model', $product->model) }}" required class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" placeholder="e.g. ADGP-370B">
                        </div>

                        <div class="lg:col-span-3">
                            <label for="category" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Category <span class="text-red-600">*</span></label>
                            <select name="category_id" id="category" required class="w-full block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white readonly">
                                <option value="">Choose category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id) === (string) $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="lg:col-span-3">
                            <label for="country" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Country of origin <span class="text-red-600">*</span></label>
                            <select name="country_of_origin" id="country" required class="w-full block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                <option value="">Choose country</option>
                                @foreach ($countries as $country)
                                    <option value="{{ $country->id }}" @selected((string) old('country_of_origin', $product->country_of_origin) === (string) $country->id)>{{ $country->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </section>

                <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <div class="flex items-start justify-between gap-4 border-b border-gray-200 px-5 py-4 dark:border-gray-700 sm:px-6">
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Product specifications</h2>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Choose an existing specification or type a new name to create it instantly.</p>
                        </div>
                        <span class="flex h-8 w-8 flex-none items-center justify-center rounded-full bg-primary-100 text-sm font-bold text-primary-700 dark:bg-primary-900/40 dark:text-primary-300">2</span>
                    </div>

                    <div class="p-5 sm:p-6">
                        <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 dark:border-gray-700 dark:bg-gray-700/30">
                            <div class="mb-4 flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <p class="text-sm font-semibold text-gray-900 dark:text-white">Add product specification</p>
                                    <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Value includes unit, for example 370W, 35 L/min or 7.5 mm.</p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="inline-flex rounded-lg border border-gray-200 bg-white p-0.5 dark:border-gray-700 dark:bg-gray-800">
                                        <button type="button" id="choose-specification-mode" class="rounded-md bg-primary-600 px-3 py-1.5 text-xs font-semibold text-white shadow-sm transition">Choose</button>
                                        <button type="button" id="new-specification-mode" class="rounded-md px-3 py-1.5 text-xs font-semibold text-gray-600 transition hover:text-gray-900 disabled:cursor-not-allowed disabled:text-gray-400 dark:text-gray-300 dark:hover:text-white dark:disabled:text-gray-600">New</button>
                                    </div>
                                    <span class="rounded-full bg-white px-2.5 py-1 text-xs font-semibold text-gray-600 ring-1 ring-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:ring-gray-700">
                                        <span id="specification-count">0</span><span id="specification-max" class="{{ $workflowIsStandOnly ? '' : 'hidden' }}"> / 10</span>
                                    </span>
                                </div>
                            </div>

                            <div class="grid gap-3 lg:grid-cols-[minmax(0,1.1fr)_minmax(0,1.1fr)_154px] lg:items-end">
                                <div>
                                    <label for="specification_picker" id="specification-name-label" class="mb-1.5 block text-xs font-medium text-gray-600 dark:text-gray-300">Specification</label>
                                    <select id="specification_picker" class="block w-full rounded-lg border border-gray-300 bg-white p-2.5 text-sm text-gray-900 focus:border-primary-500 focus:ring-primary-500 disabled:cursor-not-allowed disabled:bg-gray-100 disabled:text-gray-400 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:disabled:bg-gray-800">
                                        <option value="">Choose specification</option>
                                    </select>
                                    <input type="text" id="new_specification_name" class="hidden w-full rounded-lg border border-gray-300 bg-white p-2.5 text-sm text-gray-900 focus:border-primary-500 focus:ring-primary-500 disabled:cursor-not-allowed disabled:bg-gray-100 disabled:text-gray-400 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:disabled:bg-gray-800" placeholder="e.g. Pipe Thickness">
                                </div>

                                <div>
                                    <label for="specification_value" class="mb-1.5 block text-xs font-medium text-gray-600 dark:text-gray-300">Value <span class="text-red-600">*</span></label>
                                    <input type="text" id="specification_value" class="block w-full rounded-lg border border-gray-300 bg-white p-2.5 text-sm text-gray-900 focus:border-primary-500 focus:ring-primary-500 disabled:cursor-not-allowed disabled:bg-gray-100 disabled:text-gray-400 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:disabled:bg-gray-800" placeholder="e.g. 370W (0.5HP)">
                                </div>

                                <div>
                                    <button type="button" id="add-specification" disabled class="inline-flex h-[42px] w-full items-center justify-center rounded-lg bg-primary-700 px-3 text-sm font-semibold text-white hover:bg-primary-800 focus:outline-none focus:ring-4 focus:ring-primary-300 disabled:cursor-not-allowed disabled:bg-gray-300 disabled:text-gray-500 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800 dark:disabled:bg-gray-700 dark:disabled:text-gray-400">
                                        <svg class="mr-1.5 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                        <span id="add-specification-label">Add</span>
                                    </button>
                                </div>
                            </div>

                            <p id="specification-error" class="mt-2 hidden text-xs font-medium text-red-600 dark:text-red-400"></p>
                            <p id="specification-limit" class="mt-2 hidden text-xs font-medium text-amber-700 dark:text-amber-400">Maximum 10 specifications can be added.</p>
                        </div>

                        <div class="mt-4 overflow-hidden rounded-xl border border-gray-200 dark:border-gray-700">
                            <div class="hidden grid-cols-12 gap-3 border-b border-gray-200 bg-gray-50 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:border-gray-700 dark:bg-gray-700/30 dark:text-gray-400 sm:grid">
                                <span class="col-span-5">Specification</span>
                                <span class="col-span-6">Value</span>
                                <span class="col-span-1 text-right">Action</span>
                            </div>

                            <div id="empty-specifications" class="px-4 py-6 text-center text-sm text-gray-500 dark:text-gray-400">
                                No specifications added yet.
                            </div>
                            <div id="specification-rows"></div>
                        </div>
                    </div>
                </section>

                <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <div class="flex items-start justify-between gap-4 border-b border-gray-200 px-5 py-4 dark:border-gray-700 sm:px-6">
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Description & publishing</h2>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Add content displayed when customers scan the QR code.</p>
                        </div>
                        <span class="flex h-8 w-8 flex-none items-center justify-center rounded-full bg-primary-100 text-sm font-bold text-primary-700 dark:bg-primary-900/40 dark:text-primary-300">3</span>
                    </div>

                    <div class="grid gap-5 p-5 sm:p-6">
                        <div>
                            <div class="mb-2 flex items-center justify-between gap-3">
                                <label for="description" class="block text-sm font-medium text-gray-900 dark:text-white">Product description</label>
                                <span class="text-xs text-gray-500 dark:text-gray-400"><span id="description-count">0</span> / 2,000</span>
                            </div>
                            <textarea name="description" id="description" rows="6" maxlength="2000" class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm leading-6 text-gray-900 focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" placeholder="Describe benefits, usage and care instructions">{{ old('description', $product->description ?: $defaultDescriptionMm) }}</textarea>
                        </div>

                        <div>
                            <label for="description_en" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Product description (English)</label>
                            <textarea name="description_en" id="description_en" rows="6" maxlength="2000" class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm leading-6 text-gray-900 focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" placeholder="Describe benefits, usage and care instructions in English">{{ old('description_en', $product->description_en ?: $defaultDescriptionEn) }}</textarea>
                        </div>

                        <div>
                            <label for="website_url" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Website / QR link</label>
                            <div class="relative">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 010 5.656l-2 2a4 4 0 01-5.656-5.656l1-1m3-3 2-2a4 4 0 015.656 5.656l-1 1"/>
                                    </svg>
                                </div>
                                <input type="url" name="website_url" id="website_url" value="{{ old('website_url', $product->website_url) }}" class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 pl-10 text-sm text-gray-900 focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" placeholder="https://example.com/product/...">
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <aside class="space-y-6 lg:col-span-4">
                <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800 lg:sticky lg:top-20">
                    <div class="flex items-center justify-between border-b border-gray-200 px-5 py-4 dark:border-gray-700">
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Product preview</h2>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Customer-facing QR card</p>
                        </div>
                        <span id="preview-status" class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold"></span>
                    </div>

                    <div class="p-5">
                        <div class="mb-3 flex items-center justify-between gap-3">
                            <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Product images</h3>
                            <span class="text-xs text-gray-500 dark:text-gray-400">PNG or JPG · up to 2 MB</span>
                        </div>

                        <div class="grid grid-cols-3 gap-3">
                            <div class="col-span-2">
                                <p class="mb-2 text-xs font-medium text-gray-600 dark:text-gray-300">Main image <span class="{{ $workflowHasStand ? '' : 'hidden' }} text-red-600">*</span><span class="{{ $workflowHasStand ? 'hidden' : '' }} font-normal text-gray-400"> (Optional)</span></p>
                                <label for="main_image" class="group relative flex aspect-[3/2] cursor-pointer items-center justify-center overflow-hidden rounded-xl border-2 border-dashed border-gray-300 bg-gray-50 transition hover:border-primary-500 hover:bg-primary-50 dark:border-gray-600 dark:bg-gray-700/50 dark:hover:border-primary-500 dark:hover:bg-gray-700">
                                    <img id="main-image-preview" @if($product->image) src="{{ asset($product->image) }}" @endif class="{{ $product->image ? '' : 'hidden' }} h-full w-full object-contain" alt="Main product image preview">
                                    <div id="main-image-placeholder" class="{{ $product->image ? 'hidden' : '' }} p-4 text-center">
                                        <span class="mx-auto mb-2 flex h-10 w-10 items-center justify-center rounded-full bg-white text-gray-400 shadow-sm dark:bg-gray-800">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        </span>
                                        <p class="text-xs font-semibold text-gray-700 dark:text-gray-200">Upload main image</p>
                                    </div>
                                    <button type="button" id="main-image-remove" data-input="main_image" data-remove-input="remove_main_image" data-type="main" class="remove-selected-image absolute right-2 top-2 {{ $product->image ? 'flex' : 'hidden' }} h-7 w-7 items-center justify-center rounded-full border border-white/70 bg-white/90 text-red-600 opacity-0 shadow-lg shadow-gray-900/15 backdrop-blur transition hover:scale-105 hover:bg-red-50 hover:text-red-700 focus:opacity-100 focus:outline-none focus:ring-2 focus:ring-red-300 group-hover:opacity-100 dark:border-gray-700/80 dark:bg-gray-900/85 dark:text-red-400 dark:hover:bg-red-950/80" aria-label="Remove main image">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 18 6M6 6l12 12"/></svg>
                                    </button>
                                    <span id="main-image-change" class="absolute bottom-2 right-2 {{ $product->image ? '' : 'hidden' }} rounded-md bg-gray-900/75 px-2 py-1 text-[11px] font-medium text-white">Change</span>
                                    <input id="remove_main_image" name="remove_main_image" type="hidden" value="0">
                                    <input id="main_image" name="main_image" type="file" accept="image/png,image/jpeg" class="hidden">
                                </label>
                            </div>

                            <div>
                                <p class="mb-2 text-xs font-medium text-gray-600 dark:text-gray-300">Thumbnail</p>
                                <label for="thumbnail_image" class="group relative flex aspect-square cursor-pointer items-center justify-center overflow-hidden rounded-xl border-2 border-dashed border-gray-300 bg-gray-50 transition hover:border-primary-500 hover:bg-primary-50 dark:border-gray-600 dark:bg-gray-700/50 dark:hover:border-primary-500 dark:hover:bg-gray-700">
                                    <img id="thumbnail-image-preview" @if($product->thumbnail) src="{{ asset($product->thumbnail) }}" @endif class="{{ $product->thumbnail ? '' : 'hidden' }} h-full w-full object-contain object-left" alt="Thumbnail image preview">
                                    <div id="thumbnail-image-placeholder" class="{{ $product->thumbnail ? 'hidden' : '' }} p-2 text-center">
                                        <svg class="mx-auto mb-1.5 h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v16m8-8H4"/></svg>
                                        <p class="text-[11px] font-semibold leading-4 text-gray-700 dark:text-gray-200">Add thumbnail</p>
                                    </div>
                                    <button type="button" id="thumbnail-image-remove" data-input="thumbnail_image" data-remove-input="remove_thumbnail_image" data-type="thumbnail" class="remove-selected-image absolute right-2 top-2 {{ $product->thumbnail ? 'flex' : 'hidden' }} h-7 w-7 items-center justify-center rounded-full border border-white/70 bg-white/90 text-red-600 opacity-0 shadow-lg shadow-gray-900/15 backdrop-blur transition hover:scale-105 hover:bg-red-50 hover:text-red-700 focus:opacity-100 focus:outline-none focus:ring-2 focus:ring-red-300 group-hover:opacity-100 dark:border-gray-700/80 dark:bg-gray-900/85 dark:text-red-400 dark:hover:bg-red-950/80" aria-label="Remove thumbnail image">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 18 6M6 6l12 12"/></svg>
                                    </button>
                                    <span id="thumbnail-image-change" class="absolute bottom-2 right-2 {{ $product->thumbnail ? '' : 'hidden' }} rounded-md bg-gray-900/75 px-2 py-1 text-[11px] font-medium text-white">Change</span>
                                    <input id="remove_thumbnail_image" name="remove_thumbnail_image" type="hidden" value="0">
                                    <input id="thumbnail_image" name="thumbnail_image" type="file" accept="image/png,image/jpeg" class="hidden">
                                </label>
                            </div>

                        </div>

                        <div class="mt-5">
                            <p id="preview-category" class="text-xs font-semibold uppercase tracking-wide text-primary-600 dark:text-primary-400"></p>
                            <h3 id="preview-name" class="mt-1.5 line-clamp-2 text-lg font-bold text-gray-900 dark:text-white"></h3>
                            <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-gray-500 dark:text-gray-400">
                                <span id="preview-brand"></span>
                                <span class="h-1 w-1 rounded-full bg-gray-300 dark:bg-gray-600"></span>
                                <span id="preview-model"></span>
                            </div>
                        </div>

                        <dl class="mt-5 divide-y divide-gray-100 rounded-lg border border-gray-200 px-4 dark:divide-gray-700 dark:border-gray-700">
                            <div id="empty-preview-specifications" class="py-4 text-center text-xs text-gray-500 dark:text-gray-400">
                                Added specifications will appear here.
                            </div>
                            <div id="preview-specifications"></div>
                        </dl>

                        <div class="mt-6 border-t border-gray-200 pt-5 dark:border-gray-700">
                            <div>
                                <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Product QR Code</h3>
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Scan this code to open the product page.</p>
                            </div>

                            <div class="mt-4 grid gap-5 sm:grid-cols-[9rem_minmax(0,1fr)] sm:items-center">
                                <div class="flex aspect-square w-36 items-center justify-center overflow-hidden rounded-2xl border-2 border-dashed border-gray-200 bg-white p-3 dark:border-gray-600 dark:bg-gray-800">
                                    <img id="product-qr-image"
                                        @if ($product->qr) src="{{ asset($product->qr) }}" @endif
                                        class="{{ $product->qr ? '' : 'hidden' }} h-full w-full object-contain"
                                        alt="Product QR code">
                                    <div id="product-qr-placeholder" class="{{ $product->qr ? 'hidden' : '' }} flex h-full w-full flex-col items-center justify-center text-center">
                                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-gray-100 dark:bg-gray-700">
                                            <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M3 3h7v7H3V3zm2 2v3h3V5H5zm9-2h7v7h-7V3zm2 2v3h3V5h-3zM3 14h7v7H3v-7zm2 2v3h3v-3H5zm9-2h3v3h-3v-3zm4 0h3v7h-3v-3h-2v3h-2v-3h3v-2h1v-2z"/>
                                            </svg>
                                        </span>
                                        <p class="mt-2 text-xs font-medium text-gray-500 dark:text-gray-400">No QR code yet</p>
                                    </div>
                                </div>

                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2 text-gray-500 dark:text-gray-400">
                                        <svg class="h-4 w-4 flex-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 010 5.656l-2 2a4 4 0 01-5.656-5.656l1-1m3-3l2-2a4 4 0 015.656 5.656l-1 1"/></svg>
                                        <p class="text-xs font-semibold uppercase tracking-wide">Destination</p>
                                    </div>
                                    <a id="qr-destination-url" href="{{ $product->qr_destination ?: '#' }}" target="_blank" rel="noopener"
                                        class="mt-1.5 block break-all text-sm font-medium leading-5 {{ $product->qr_destination ? 'text-primary-700 hover:underline dark:text-primary-400' : 'pointer-events-none text-red-600 dark:text-red-400' }}">
                                        {{ $product->qr_destination ?: 'QR code error: Destination link is missing. Please regenerate.' }}
                                    </a>
                                    <button type="button" id="generate-qr-button"
                                        class="mt-4 inline-flex w-full items-center justify-center rounded-lg bg-primary-700 px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-primary-800 focus:outline-none focus:ring-4 focus:ring-primary-300 disabled:cursor-not-allowed disabled:opacity-60 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800 sm:w-auto">
                                        <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                        <span id="generate-qr-button-label">{{ $product->qr ? 'Regenerate QR Code' : 'Generate QR Code' }}</span>
                                    </button>
                                    <p id="qr-generation-message" class="mt-2 hidden text-xs" role="status"></p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 border-t border-gray-200 pt-5 dark:border-gray-700">
                            <div class="mb-3 flex items-center justify-between gap-3">
                                <div>
                                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Brand icon</h3>
                                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">PNG or JPG · up to 2 MB</p>
                                </div>
                            </div>
                            <label for="brand_icon" class="group relative flex h-28 w-28 cursor-pointer items-center justify-center overflow-hidden rounded-xl border-2 border-dashed border-gray-300 bg-gray-50 transition hover:border-primary-500 hover:bg-primary-50 dark:border-gray-600 dark:bg-gray-700/50 dark:hover:border-primary-500 dark:hover:bg-gray-700">
                                <img id="brand-icon-image-preview" @if($product->brand_icon) src="{{ asset($product->brand_icon) }}" @endif class="{{ $product->brand_icon ? '' : 'hidden' }} h-full w-full object-contain p-2" alt="Brand icon preview">
                                <div id="brand-icon-image-placeholder" class="{{ $product->brand_icon ? 'hidden' : '' }} p-2 text-center">
                                    <svg class="mx-auto mb-1.5 h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v16m8-8H4"/></svg>
                                    <p class="text-[11px] font-semibold leading-4 text-gray-700 dark:text-gray-200">Add brand icon</p>
                                </div>
                                <button type="button" id="brand-icon-image-remove" data-input="brand_icon" data-remove-input="remove_brand_icon" data-type="brand-icon" class="remove-selected-image absolute right-2 top-2 {{ $product->brand_icon ? 'flex' : 'hidden' }} h-7 w-7 items-center justify-center rounded-full border border-white/70 bg-white/90 text-red-600 opacity-0 shadow-lg shadow-gray-900/15 backdrop-blur transition hover:scale-105 hover:bg-red-50 hover:text-red-700 focus:opacity-100 focus:outline-none focus:ring-2 focus:ring-red-300 group-hover:opacity-100 dark:border-gray-700/80 dark:bg-gray-900/85 dark:text-red-400 dark:hover:bg-red-950/80" aria-label="Remove brand icon">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 18 6M6 6l12 12"/></svg>
                                </button>
                                <span id="brand-icon-image-change" class="absolute bottom-2 right-2 {{ $product->brand_icon ? '' : 'hidden' }} rounded-md bg-gray-900/75 px-2 py-1 text-[11px] font-medium text-white">Change</span>
                                <input id="remove_brand_icon" name="remove_brand_icon" type="hidden" value="0">
                                <input id="brand_icon" name="brand_icon" type="file" accept="image/png,image/jpeg" class="hidden">
                            </label>
                        </div>
                    </div>

                    <div class="border-t border-gray-200 bg-gray-50 px-5 py-4 dark:border-gray-700 dark:bg-gray-800">
                        <div class="flex flex-col gap-3 sm:flex-row lg:flex-col xl:flex-row">
                            <input type="hidden" name="return_url" value="{{ url()->previous() }}">

                            <a href="{{ route('products.index') }}" class="inline-flex flex-1 items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-100 focus:outline-none focus:ring-4 focus:ring-gray-200 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600 dark:focus:ring-gray-700">Cancel</a>
                            @if ($canWorkflowAction || $canEditDefault)
                                <button type="submit" id="update-product-button" class="inline-flex flex-1 items-center justify-center rounded-lg bg-primary-700 px-4 py-2.5 text-sm font-medium text-white hover:bg-primary-800 focus:outline-none focus:ring-4 focus:ring-primary-300 disabled:cursor-not-allowed disabled:opacity-60 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                                    <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <span id="update-product-button-label">Update product</span>
                                </button>
                            @endif

                            @if ($canWorkflowAction && $currentWorkflowStep)
                            
                                @php
                                    $workflowButtonLabel = match (strtolower($currentWorkflowStep->action)) {
                                        'checked' => 'Check',
                                        'exported' => 'Export',
                                        'finished' => 'Finish',
                                        default => $currentWorkflowStep->name,
                                    };
                                @endphp
                                <button type="button" id="workflow-action-button" data-action-label="{{ $workflowButtonLabel }}" class="inline-flex flex-1 items-center justify-center rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-200 dark:bg-emerald-600 dark:hover:bg-emerald-700 dark:focus:ring-emerald-900">
                                    <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 13 4 4L19 7"/>
                                    </svg>
                                    {{ $workflowButtonLabel }}
                                </button>
                            @endif

                        </div>
                        <p class="mt-3 text-center text-xs text-gray-500 dark:text-gray-400">Changes will update this product and its specifications.</p>

                        <div id="api-validation-errors" class="mx-auto mt-6 hidden w-full max-w-screen-2xl px-4s sm:px-6s lg:px-8s" role="alert">
                            <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700 dark:border-red-900 dark:bg-red-900/20 dark:text-red-300">
                                <p class="font-semibold">Please check the form and try again.</p>
                                <ul id="api-validation-error-list" class="mt-2 list-disc space-y-1 pl-5"></ul>
                            </div>
                        </div>
                    </div>
                </section>

                 
            </aside>

            <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800 lg:col-span-12">
                <div class="grid gap-6 px-5 py-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($workflowActionTimeline as $timelineItem)
                        @php
                            $timelineUser = $timelineItem['user'];
                            $timelineCompleted = $timelineItem['completed'] && $timelineUser;
                            $timelineDepartment = $timelineUser?->department?->name;
                        @endphp
                        <div class="{{ $timelineCompleted ? 'text-blue-900 dark:text-blue-200' : 'text-gray-300 dark:text-gray-600' }}">
                            <p class="text-sm font-medium {{ $timelineCompleted ? 'text-gray-700 dark:text-gray-300' : 'text-gray-300 dark:text-gray-600' }}">
                                {{ $timelineItem['label'] }}
                            </p>
                            @if ($timelineCompleted)
                                <p class="mt-4 text-sm font-bold">{{ $timelineUser->name }}</p>
                                <p class="mt-4 text-sm font-bold">({{ $timelineDepartment ?: '—' }})</p>
                                <p class="mt-4 text-sm font-bold">{{ $timelineItem['acted_at']?->format('Y-m-d H:i:s') }}</p>
                            @else
                                <div class="mt-4 space-y-4">
                                    <p class="h-4 w-32 rounded bg-gray-100 dark:bg-gray-700"></p>
                                    <p class="h-4 w-24 rounded bg-gray-100 dark:bg-gray-700"></p>
                                    <p class="h-4 w-36 rounded bg-gray-100 dark:bg-gray-700"></p>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>

        
        </div>
    </form>

</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/index.js"></script>
<script>
    // Using jQuery DOM same as weather forecast json
    $(document).ready(function() {

        const maxSpecifications = 10;
        const fixedOnlineSpecifications = ['Weight', 'Length', 'Width', 'Height', 'Size'];
        const fixedStandSpecifications = ['Weight'];
        const hasExistingMainImage = @js(filled($product->image));
        const selectedWorkflowSlug = @js($workflowSlug);
        const hasSpecificationLimit = selectedWorkflowSlug === 'stand-only';
        const requiresMainImage = selectedWorkflowSlug.includes('stand');
        const requiresOnlineDate = selectedWorkflowSlug.includes('online');
        const initialProductCode = @js($product->product_code);
        let qrButtonLabel = @js($product->qr ? 'Regenerate QR Code' : 'Generate QR Code');
        const categories = @js($categories);
        const statuses = @js($statuses);
        let availableSpecifications = [...new Set(@js($specifications))];
        let nextId = 1;
        let entryMode = 'choose';
        let rows = (@js(old('specifications', $initialSpecifications)) || [])
            .filter(row => String(row.name || '').trim() || String(row.value || '').trim())
            .map(row => ({ id: nextId++, name: row.name || '', value: row.value || '' }));

        rows.forEach(row => {
            if (row.name && !availableSpecifications.some(name => normalize(name) === normalize(row.name))) {
                availableSpecifications.push(row.name);
            }
        });

        const activeModeClasses = 'bg-primary-600 text-white shadow-sm';
        const inactiveModeClasses = 'text-gray-600 hover:text-gray-900 dark:text-gray-300 dark:hover:text-white';

        function normalize(value) {
            return String(value || '').trim().replace(/\s+/g, ' ').toLocaleLowerCase();
        }

        function escapeHtml(value) {
            return $('<div>').text(value == null ? '' : String(value)).html()
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function isSelected(name, exceptId = null) {
            return rows.some(row => row.id !== exceptId && normalize(row.name) === normalize(name));
        }

        function fixedRequiredSpecifications() {
            const names = [];
            if (requiresOnlineDate) names.push(...fixedStandSpecifications);
            if (requiresMainImage) names.push(...fixedStandSpecifications);

            return [...new Set(names)];
        }

        function isFixedWorkflowSpecification(row) {
            return fixedRequiredSpecifications().some(name => normalize(name) === normalize(row.name));
        }

        function ensureFixedWorkflowSpecifications() {
            fixedRequiredSpecifications().forEach(name => {
                if (!availableSpecifications.some(item => normalize(item) === normalize(name))) {
                    availableSpecifications.push(name);
                }

                if (!rows.some(row => normalize(row.name) === normalize(name))) {
                    rows.push({ id: nextId++, name, value: '' });
                }
            });
        }

        function entryName() {
            const value = entryMode === 'new' ? $('#new_specification_name').val() : $('#specification_picker').val();
            return String(value || '').trim().replace(/\s+/g, ' ');
        }

        function showError(message = '') {
            $('#specification-error').text(message).toggleClass('hidden', !message);
        }

        function renderPicker() {
            const selected = $('#specification_picker').val() || '';
            const options = ['<option value="">Choose specification</option>'];
            availableSpecifications.forEach(name => {
                options.push(`<option value="${escapeHtml(name)}" ${isSelected(name) ? 'disabled' : ''}>${escapeHtml(name)}</option>`);
            });
            $('#specification_picker').html(options.join('')).val(selected);
        }

        function initializeSpecificationSelect2() {
            const $picker = $('#specification_picker');

            if (!$picker.hasClass('select2-hidden-accessible')) {
                $picker.select2({
                    placeholder: 'Choose specification',
                });
            } else {
                $picker.trigger('change.select2');
            }

            $('.specification-row-name').each(function () {
                const $select = $(this);

                if (!$select.hasClass('select2-hidden-accessible')) {
                    $select.select2({
                        placeholder: 'Choose specification',
                    });
                }
            });
        }

        function renderRows() {
            const optionsFor = row => availableSpecifications.map(name =>
                `<option value="${escapeHtml(name)}" ${normalize(row.name) === normalize(name) ? 'selected' : ''} ${isSelected(name, row.id) ? 'disabled' : ''}>${escapeHtml(name)}</option>`
            ).join('');

            $('#specification-rows').html(rows.map((row, index) => {
                const fixed = isFixedWorkflowSpecification(row);

                return `
                <div class="grid gap-2 border-t border-gray-100 px-4 py-3 first:border-t-0 dark:border-gray-700 sm:grid-cols-12 sm:items-center" data-row-id="${row.id}">
                    <div class="sm:col-span-5">
                        <label for="selected-specification-name-${row.id}" class="sr-only">Specification name</label>
                        ${fixed
                            ? `<input type="hidden" name="specifications[${index}][name]" value="${escapeHtml(row.name)}"><div class="flex min-h-[42px] items-center justify-between rounded-lg border border-blue-200 bg-blue-50 px-3 py-2 text-sm font-semibold text-blue-800 dark:border-blue-800 dark:bg-blue-900/30 dark:text-blue-200"><span>${escapeHtml(row.name)}</span><span class="text-[10px] font-bold uppercase tracking-wide text-blue-500">Required</span></div>`
                            : `<select name="specifications[${index}][name]" id="selected-specification-name-${row.id}" class="specification-row-name block w-full rounded-lg border border-gray-300 bg-white p-2 text-sm font-semibold text-gray-900 focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white">${optionsFor(row)}</select>`}
                    </div>
                    <div class="sm:col-span-6">
                        <label for="selected-specification-value-${row.id}" class="sr-only">Specification value</label>
                        <input value="${escapeHtml(row.value)}" name="specifications[${index}][value]" id="selected-specification-value-${row.id}" required class="specification-row-value block w-full rounded-lg border border-gray-300 bg-white p-2 text-sm text-gray-900 focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" placeholder="e.g. 370W (0.5HP)">
                    </div>
                    <div class="flex justify-end sm:col-span-1">
                        ${fixed ? `<span class="inline-flex h-8 w-8 items-center justify-center text-blue-400" title="Required for selected workflow"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-4 4h8a2 2 0 0 0 2-2v-6a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2Zm1-10V7a3 3 0 0 1 6 0v4"/></svg></span>` : `<button type="button" class="remove-specification inline-flex h-8 w-8 items-center justify-center rounded-lg text-gray-400 hover:bg-red-50 hover:text-red-600 dark:hover:bg-red-900/20 dark:hover:text-red-400" aria-label="Remove specification">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>`}
                    </div>
                </div>`;
            }).join(''));

            const limitReached = hasSpecificationLimit && rows.length >= maxSpecifications;
            $('#specification-count').text(rows.length);
            $('#specification-max').toggleClass('hidden', !hasSpecificationLimit);
            $('#empty-specifications').toggleClass('hidden', rows.length > 0);
            $('#specification-limit').toggleClass('hidden', !limitReached);
            $('#new-specification-mode, #specification_picker, #new_specification_name, #specification_value').prop('disabled', limitReached);
            renderPicker();
            initializeSpecificationSelect2();
            renderPreviewSpecifications();
            updateAddButton();
        }

        function renderPreviewSpecifications() {
            const populated = rows.filter(row => normalize(row.name) || String(row.value || '').trim());
            $('#empty-preview-specifications').toggleClass('hidden', populated.length > 0);
            $('#preview-specifications').html(populated.map(row => `
                <div class="flex items-center justify-between gap-4 py-2.5 text-sm">
                    <dt class="text-gray-500 dark:text-gray-400">${escapeHtml(row.name)}</dt>
                    <dd class="text-right font-medium text-gray-900 dark:text-white">${escapeHtml(row.value || '—')}</dd>
                </div>`).join(''));
        }

        function setEntryMode(mode) {
            if (mode === 'new' && hasSpecificationLimit && rows.length >= maxSpecifications) return;
            entryMode = mode;
            showError();
            const isNew = mode === 'new';
            $('#specification_picker').toggleClass('hidden', isNew);
            $('#specification_picker').next('.select2-container').toggle(!isNew);
            $('#new_specification_name').toggleClass('hidden', !isNew).toggleClass('block', isNew);
            $('#specification-name-label').text(isNew ? 'New specification name' : 'Specification');
            $('#add-specification-label').text(isNew ? 'Create & add' : 'Add');
            $('#choose-specification-mode').toggleClass(activeModeClasses, !isNew).toggleClass(inactiveModeClasses, isNew);
            $('#new-specification-mode').toggleClass(activeModeClasses, isNew).toggleClass(inactiveModeClasses, !isNew);
            if (isNew) $('#specification_picker').val(''); else $('#new_specification_name').val('');
            if (isNew) {
                $('#new_specification_name').trigger('focus');
            } else {
                $('#specification_picker').next('.select2-container').find('.select2-selection').trigger('focus');
            }
            updateAddButton();
        }

        function updateAddButton() {
            const name = entryName();
            $('#add-specification').prop('disabled', (hasSpecificationLimit && rows.length >= maxSpecifications) || !name || isSelected(name));
        }

        function addSpecification() {
            showError();
            if (hasSpecificationLimit && rows.length >= maxSpecifications) return showError('Stand Only workflow allows a maximum of 10 specifications.');
            const requestedName = entryName();
            if (!requestedName) return showError(entryMode === 'new' ? 'Enter a specification name.' : 'Choose a specification first.');
            const existingName = availableSpecifications.find(name => normalize(name) === normalize(requestedName));
            const name = existingName || requestedName;
            if (isSelected(name)) return showError('This specification has already been added to this product.');
            if (!existingName) availableSpecifications.push(name);
            rows.push({ id: nextId++, name, value: String($('#specification_value').val() || '').trim() });
            $('#specification_picker, #new_specification_name, #specification_value').val('');
            setEntryMode('choose');
            renderRows();
        }

        function updateProductPreview() {
            const category = categories.find(item => String(item.id) === String($('#category').val()));
            const status = statuses.find(item => String(item.id) === String($('#status').val()));
            const statusName = status ? status.name : '';
            const isActiveStatus = statusName.toLowerCase() === 'active';
            $('#preview-category').text(category ? category.name : 'No category selected');
            $('#preview-name').text($('#name').val() || 'Untitled product');
            $('#preview-brand').text($('#brand').val());
            $('#preview-model').text($('#model').val());
            $('#description-count').text($('#description').val().length);
            $('#preview-status').text(statusName || 'No status')
                .toggleClass('bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300', isActiveStatus)
                .toggleClass('bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-300', !isActiveStatus);

        }

        function previewImage(input, type) {
            const file = input.files && input.files[0];
            if (!file) return;
            const removeInputId = $(`#${type}-image-remove`).data('remove-input');
            if (removeInputId) $(`#${removeInputId}`).val('0');
            const reader = new FileReader();
            reader.onload = event => {
                $(`#${type}-image-preview`).attr('src', event.target.result).removeClass('hidden');
                $(`#${type}-image-placeholder`).addClass('hidden');
                $(`#${type}-image-change`).removeClass('hidden');
                $(`#${type}-image-remove`).removeClass('hidden').addClass('flex');
            };
            reader.readAsDataURL(file);
        }

        function clearSelectedImage(inputId, type, removeInputId = null) {
            $(`#${inputId}`).val('');
            if (removeInputId) $(`#${removeInputId}`).val('1');
            $(`#${type}-image-preview`).removeAttr('src').addClass('hidden');
            $(`#${type}-image-placeholder`).removeClass('hidden');
            $(`#${type}-image-change`).addClass('hidden');
            $(`#${type}-image-remove`).addClass('hidden').removeClass('flex');
        }

        function displayValidationErrors(errors) {
            const messages = Object.values(errors).flat();
            $('#api-validation-error-list').html(messages.map(message => `<li>${escapeHtml(message)}</li>`).join(''));
            $('#api-validation-errors').toggleClass('hidden', messages.length === 0);
            if (messages.length) {
                document.getElementById('api-validation-errors').scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }

        function clientValidationErrors() {
            const errors = {};
            const requiredFields = {
                product_code: 'Product code is required.',
                status: 'Status is required.',
                name: 'Name is required.',
                product_name: 'Product full name is required.',
                brand: 'Brand is required.',
                model: 'Model is required.',
                category: 'Category is required.',
                country: 'Country of origin is required.'
            };

            Object.entries(requiredFields).forEach(([id, message]) => {
                if (!String($(`#${id}`).val() || '').trim()) errors[id] = [message];
            });

            const mainImage = document.getElementById('main_image').files[0];
            const mainImageRemoved = $('#remove_main_image').val() === '1';
            if (requiresMainImage && !mainImage && (!hasExistingMainImage || mainImageRemoved)) {
                errors.main_image = ['Main image is required for workflows that include Stand.'];
            }

            if (requiresOnlineDate && !String($('#online_date').val() || '').trim()) {
                errors.online_date = ['Online Date is required for workflows that include Online.'];
            }

            if (!rows.length) {
                errors.specifications = ['At least one product specification is required.'];
            } else if (hasSpecificationLimit && rows.length > maxSpecifications) {
                errors.specifications = ['Stand Only workflow allows a maximum of 10 specifications.'];
            } else {
                rows.forEach((row, index) => {
                    if (!String(row.name || '').trim()) errors[`specifications.${index}.name`] = [`Specification ${index + 1} name is required.`];
                    if (!String(row.value || '').trim()) errors[`specifications.${index}.value`] = [`Specification '${row.name}' value is required.`];
                });
            }

            return errors;
        }

        $('#choose-specification-mode').on('click', () => setEntryMode('choose'));
        $('#new-specification-mode').on('click', () => setEntryMode('new'));
        $('#add-specification').on('click', addSpecification);
        $('#specification_picker, #new_specification_name, #specification_value').on('input change', updateAddButton).on('keydown', event => {
            if (event.key === 'Enter') { event.preventDefault(); addSpecification(); }
        });
        $('#specification-rows').on('input', '.specification-row-value', function () {
            rows.find(row => row.id === Number($(this).closest('[data-row-id]').data('row-id'))).value = $(this).val();
            renderPreviewSpecifications();
        }).on('change', '.specification-row-name', function () {
            const row = rows.find(item => item.id === Number($(this).closest('[data-row-id]').data('row-id')));
            if (isSelected($(this).val(), row.id)) return showError('This specification has already been added to this product.');
            row.name = $(this).val(); showError(); renderRows();
        }).on('click', '.remove-specification', function () {
            const id = Number($(this).closest('[data-row-id]').data('row-id'));
            const row = rows.find(item => item.id === id);
            if (row && isFixedWorkflowSpecification(row)) return;
            rows = rows.filter(row => row.id !== id); showError(); renderRows();
        });
        $('#name, #brand, #model, #category, #status, #website_url, #description').on('input change', updateProductPreview);
        $('#main_image').on('change', function () { previewImage(this, 'main'); });
        $('#thumbnail_image').on('change', function () { previewImage(this, 'thumbnail'); });
        $('#brand_icon').on('change', function () { previewImage(this, 'brand-icon'); });
        $('.remove-selected-image').on('click', function (event) {
            event.preventDefault();
            event.stopPropagation();
            clearSelectedImage($(this).data('input'), $(this).data('type'), $(this).data('remove-input'));
        });
        $('#workflow-action-button').on('click', function () {
            const $button = $(this);
            const actionLabel = $button.data('action-label') || 'complete this action';

            Swal.fire({
                icon: 'question',
                title: `Are you sure to ${actionLabel}?`,
                text: 'This workflow action will be recorded for this product.',
                showCancelButton: true,
                confirmButtonText: actionLabel,
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#059669',
            }).then((result) => {
                if (!result.isConfirmed) return;

                $button.prop('disabled', true).addClass('cursor-not-allowed opacity-70');
                document.getElementById('workflow-action-form')?.submit();
            });
        });
        const minimumOnlineDate = @js($minimumOnlineDate);
        flatpickr('#online_date', {
            allowInput: false,
            altInput: true,
            minDate: minimumOnlineDate,
            dateFormat: 'Y-m-d',
            plugins: [new monthSelectPlugin({
                shorthand: false,
                dateFormat: 'Y-m-d',
                altFormat: 'F Y',
            })],
        });
        $('.workflow-preview-radio').on('change', function () {
            $('.workflow-preview-card').each(function () {
                const selected = $(this).find('.workflow-preview-radio').is(':checked');
                $(this).toggleClass('border-blue-600 bg-blue-600 shadow-md ring-2 ring-blue-200 dark:border-blue-500 dark:bg-blue-600 dark:ring-blue-900', selected)
                    .toggleClass('border-blue-200 bg-blue-50 dark:border-blue-800 dark:bg-blue-900/30', !selected);
            });
        }).trigger('change');

        $('#generate-qr-button').on('click', function () {
            const $button = $(this);
            const $message = $('#qr-generation-message');
            const generateUrl = @js(url('/products-generate-qr')).replace(/\/$/, '');

            $button.prop('disabled', true);
            $('#generate-qr-button-label').text('Generating...');
            $message.addClass('hidden').removeClass('text-green-600 text-red-600 dark:text-green-400 dark:text-red-400').text('');

            $.ajax({
                url: `${generateUrl}/${encodeURIComponent(initialProductCode)}/svg`,
                method: 'GET',
                dataType: 'json',
                headers: { Accept: 'application/json' }
            }).done(response => {
                if (!response.success || !response.data?.url) {
                    $message.text(response.message || 'Unable to generate the QR code.')
                        .removeClass('hidden')
                        .addClass('text-red-600 dark:text-red-400');
                    $button.prop('disabled', false);
                    $('#generate-qr-button-label').text(qrButtonLabel);
                    return;
                }

                $('#product-qr-image')
                    .attr('src', `${response.data.url}?v=${Date.now()}`)
                    .removeClass('hidden');
                $('#product-qr-placeholder').addClass('hidden');
                if (response.data.destination_url) {
                    $('#qr-destination-url')
                        .attr('href', response.data.destination_url)
                        .text(response.data.destination_url)
                        .removeClass('pointer-events-none text-amber-600 dark:text-amber-400')
                        .addClass('text-primary-700 hover:underline dark:text-primary-400');
                }
                $button.prop('disabled', false);
                qrButtonLabel = 'Regenerate QR Code';
                $('#generate-qr-button-label').text(qrButtonLabel);
                $message.text(response.message || 'QR code generated successfully.')
                    .removeClass('hidden')
                    .addClass('text-green-600 dark:text-green-400');
            }).fail(xhr => {
                const message = xhr.responseJSON?.message || 'Unable to generate the QR code. Please try again.';
                $message.text(message).removeClass('hidden').addClass('text-red-600 dark:text-red-400');
                $button.prop('disabled', false);
                $('#generate-qr-button-label').text(qrButtonLabel);
            });
        });

        ensureFixedWorkflowSpecifications();
        renderRows();
        updateProductPreview();



        $('#category').select2({
            placeholder: 'Choose a Category',
        });
        $('#category').on('select2:opening', function (event) {
            event.preventDefault();
        });
        $('#country').select2({
            placeholder: 'Choose a Category',
        });
        
        $('#product_code').on('blur', async () => {
            console.log("hay");
            var product_code = $('#product_code').val();

            if (product_code === initialProductCode) {
                return;
            }

            await $.ajax({
                url:"{{url('/productsearch')}}",
                method:"GET",
                data:{"product_code":product_code},
                beforeSend:function(){
                    $(".loader").addClass("show");
                },
                success:function(response){
                    console.log(response); // {status: 'scuccess', data: Array(2)}

                    var data = response.data;

                    // console.log(data);

                    $("#product_name").val(data.product_name).trigger('input');
                    $("#brand").val(data.brand).trigger('input');
                    
                    $("#category option").filter(function () {
                        return $(this).text().trim() === data.maincategory;
                    }).prop("selected", true);
                    $("#category").trigger('change');

                },
                // error:function(response){
                //      console.log(response);
                // },
                complete:function(){
                    console.log("complete:");
                    $(".loader").removeClass("show");
                }
            });
        });



        // Start Product Save
            let isSubmitting = false;
            $('#product-edit-form').on('submit', function (event) {
                event.preventDefault();
                showError();

                const errors = clientValidationErrors();
                if (Object.keys(errors).length) {
                    displayValidationErrors(errors);
                    return;
                }

                displayValidationErrors({});
                // $.ajax({
                //     url: this.action,
                //     method: 'POST',
                //     data: new FormData(this),
                //     processData: false,
                //     contentType: false,
                //     headers: { 'Accept': 'application/json' }
                // }).done(response => {
                //     window.location.href = response.redirect;
                // }).fail(xhr => {
                //     const response = xhr.responseJSON || {};
                //     displayValidationErrors(response.errors || { request: [response.message || 'Unable to save the product. Please try again.'] });
                //     $button.prop('disabled', false);
                //     $('#update-product-button-label').text('Create product');
                // });

                Swal.fire({
                    icon: "question",
                    title: "Are you sure to update product?",
                    // text: ``,
                    showCancelButton: true,
                }).then((result) => {
                    if(result.isConfirmed)
                    {
                        isSubmitting = true;                            
                        $(".fullloader").removeClass("hidden");
                        // Swal.disableButtons();

                        $('#update-product-button').prop('disabled', true);
                        $('#update-product-button-label').text('Updating...');

                        console.log('submit');
                        const form = document.getElementById('product-edit-form');
                        const formData = new FormData(form);

                        $.ajax({
                            url: form.action,
                            type:"POST",
                            dataType: "json",
                            data:formData,
                            processData: false,
                            contentType: false,
                            headers: {
                                Accept: 'application/json'
                            },
                            success:async function(response){
                                console.log(response);

                                const data = response;
                                const caneditDefault = @json($canEditDefault);

                                if(data.success){
                                    Swal.fire({
                                        icon: "success",
                                        title: "Product updated successfully!",
                                        text: data.message,
                                    });
                                    
                                    // setTimeout(() => {                                            
                                    //     window.location.href="{{ route('products.index') }}";
                                    // }, 3000);

                                    $('#update-product-button').prop('disabled', false);
                                    $('#update-product-button-label').text('Update product');
                                    
                                    if(caneditDefault){
                                        setTimeout(() => {                                            
                                            window.location.href = document.querySelector('[name="return_url"]')?.value || "{{ route('products.index') }}";
                                        }, 3000);
                                    }


                                }else{
                                    Swal.fire({
                                        icon: "error",
                                        title: "Product Save Error!!",
                                        text: `${data.message}`,
                                    });

                                    isSubmitting = false;
                                    $(".fullloader").addClass("hidden");
                                    $('#update-product-button').prop('disabled', false);
                                    $('#update-product-button-label').text('Update product');

                                }
                            },
                            error:function(xhr){
                                console.log("Error: ", xhr);

                                const response = xhr.responseJSON || {};
                                const serverErrors = response.errors || {
                                    request: [response.message || 'Something went wrong while updating the product.']
                                };
                                const messages = Object.values(serverErrors).flat();

                                displayValidationErrors(serverErrors);

                                Swal.fire({
                                    icon: "error",
                                    title: xhr.status === 422 ? "Please check the form" : "Product Update Error",
                                    html: `<ul class="space-y-1 text-left">${messages.map(message => `<li>• ${escapeHtml(message)}</li>`).join('')}</ul>`,
                                });

                                isSubmitting = false;
                                $(".fullloader").addClass("hidden");
                                $('#update-product-button').prop('disabled', false);
                                $('#update-product-button-label').text('Update product');

                            },
                        
                        });

                    }
                })
            });

        // End Product Save

    });

</script>
@endsection
