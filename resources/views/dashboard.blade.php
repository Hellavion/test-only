@extends('layouts.app')

@section('title', 'Бронирование автомобилей')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">Бронирование служебного автомобиля</h2>

            <div class="card mb-4">
                <div class="card-body">
                    <p class="mb-1"><strong>Сотрудник:</strong> {{ $user->name }}</p>
                    <p class="mb-0"><strong>Должность:</strong> {{ $user->position->name ?? 'Не указана' }}</p>
                    @if($user->position)
                        <p class="mb-0"><strong>Доступные категории:</strong>
                            {{ $user->position->comfortCategories->pluck('name')->join(', ') }}
                        </p>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Поиск доступных автомобилей</h5>
                </div>
                <div class="card-body">
                    <form id="searchForm">
                        <div class="row">
                            <div class="col-md-3">
                                <label for="start_at" class="form-label">Начало поездки</label>
                                <input type="datetime-local" class="form-control" id="start_at" name="start_at" required>
                            </div>
                            <div class="col-md-3">
                                <label for="end_at" class="form-label">Окончание поездки</label>
                                <input type="datetime-local" class="form-control" id="end_at" name="end_at" required>
                            </div>
                            <div class="col-md-3">
                                <label for="car_model_id" class="form-label">Модель</label>
                                <select class="form-select" id="car_model_id" name="car_model_id">
                                    <option value="">Все модели</option>
                                    @foreach($carModels as $model)
                                        <option value="{{ $model->id }}">{{ $model->brand }} {{ $model->model }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="comfort_category_id" class="form-label">Категория</label>
                                <select class="form-select" id="comfort_category_id" name="comfort_category_id">
                                    <option value="">Все категории</option>
                                    @foreach($comfortCategories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">Найти автомобили</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div id="results" class="mt-4"></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/dashboard.js') }}"></script>
@endpush
