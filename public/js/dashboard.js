$(document).ready(function() {
    $('#searchForm').on('submit', function(e) {
        e.preventDefault();

        const formData = $(this).serialize();

        $.ajax({
            url: '/api/available-cars?' + formData,
            method: 'GET',
            success: function(cars) {
                const $results = $('#results');

                if (cars.length === 0) {
                    $results.html(`
                        <div class="alert alert-info">
                            Нет доступных автомобилей на выбранное время
                        </div>
                    `);
                    return;
                }

                let carsHtml = `<h4 class="mb-3">Доступные автомобили (${cars.length})</h4><div class="row">`;

                $.each(cars, function(index, car) {
                    carsHtml += `
                        <div class="col-md-6 mb-3">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">${car.brand} ${car.model}</h5>
                                    <p class="card-text mb-1">
                                        <strong>Госномер:</strong> ${car.license_plate}<br>
                                        <strong>Год выпуска:</strong> ${car.year}<br>
                                        <strong>Категория:</strong> ${car.comfort_category}<br>
                                        <strong>Водитель:</strong> ${car.driver_name}<br>
                                        <strong>Телефон:</strong> ${car.driver_phone}
                                    </p>
                                </div>
                            </div>
                        </div>
                    `;
                });

                carsHtml += '</div>';
                $results.html(carsHtml);
            },
            error: function() {
                $('#results').html(`
                    <div class="alert alert-danger">
                        Ошибка при загрузке данных
                    </div>
                `);
            }
        });
    });
});
