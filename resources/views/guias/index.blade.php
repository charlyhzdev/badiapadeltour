@extends('layouts.guides')

@section('title', 'Guías y Consejos - Badia Padel Tour')

@section('content')
<div class="container py-5">
    <!-- Hero Section -->
    <div class="row mb-5">
        <div class="col-lg-8 mx-auto text-center">
            <h1 class="display-4 fw-bold mb-3">Guías y Consejos</h1>
            <p class="lead text-muted">Todo lo que necesitas saber sobre pádel, equipamiento y técnicas</p>
        </div>
    </div>

    <!-- Categorías de Guías -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card guide-card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-lightbulb text-primary" style="font-size: 3rem;"></i>
                    </div>
                    <h5 class="card-title">Guías de Compra</h5>
                    <p class="card-text text-muted">Consejos para elegir el equipamiento perfecto</p>
                    <a href="#buying-guides" class="btn btn-outline-primary">Ver Guías</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card guide-card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-rulers text-primary" style="font-size: 3rem;"></i>
                    </div>
                    <h5 class="card-title">Guías de Tallas</h5>
                    <p class="card-text text-muted">Encuentra tu talla perfecta</p>
                    <a href="#size-guides" class="btn btn-outline-primary">Ver Tallas</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card guide-card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-trophy text-primary" style="font-size: 3rem;"></i>
                    </div>
                    <h5 class="card-title">Consejos de Juego</h5>
                    <p class="card-text text-muted">Mejora tu técnica y estrategia</p>
                    <a href="#game-tips" class="btn btn-outline-primary">Ver Consejos</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Guías de Compra -->
    <div id="buying-guides" class="mb-5">
        <h2 class="mb-4"><i class="bi bi-bag-check me-2"></i>Guías de Compra</h2>
        <div class="accordion guide-accordion" id="buyingGuidesAccordion">
            <!-- Guía de Palas -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#palas">
                        <i class="bi bi-circle-fill text-primary me-2" style="font-size: 0.5rem;"></i>
                        Cómo elegir tu pala de pádel
                    </button>
                </h2>
                <div id="palas" class="accordion-collapse collapse show" data-bs-parent="#buyingGuidesAccordion">
                    <div class="accordion-body">
                        <h5>Factores a considerar:</h5>
                        <ul class="list-group list-group-flush mb-3">
                            <li class="list-group-item"><strong>Forma:</strong>
                                <ul>
                                    <li><strong>Redonda:</strong> Máximo control, ideal para principiantes. Punto dulce amplio.</li>
                                    <li><strong>Lágrima/Gota:</strong> Balance entre control y potencia. Versátil para nivel intermedio.</li>
                                    <li><strong>Diamante:</strong> Máxima potencia, para jugadores avanzados. Punto dulce reducido.</li>
                                </ul>
                            </li>
                            <li class="list-group-item"><strong>Peso:</strong> 360-370g para hombres, 350-365g para mujeres. Más ligeras para principiantes.</li>
                            <li class="list-group-item"><strong>Balance:</strong> Bajo (control), medio (versátil), alto (potencia).</li>
                            <li class="list-group-item"><strong>Materiales:</strong>
                                <ul>
                                    <li><strong>Fibra de vidrio:</strong> Flexibilidad y confort, ideal para principiantes.</li>
                                    <li><strong>Carbono:</strong> Rigidez y potencia, para jugadores avanzados.</li>
                                    <li><strong>Grafeno/Kevlar:</strong> Tecnologías premium para profesionales.</li>
                                </ul>
                            </li>
                        </ul>
                        <div class="alert alert-info">
                            <strong><i class="bi bi-info-circle me-2"></i>Consejo:</strong> Tu primera pala debe ser de control (redonda, peso medio-bajo) para desarrollar buena técnica.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Guía de Calzado -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#calzado">
                        <i class="bi bi-circle-fill text-primary me-2" style="font-size: 0.5rem;"></i>
                        Calzado específico para pádel
                    </button>
                </h2>
                <div id="calzado" class="accordion-collapse collapse" data-bs-parent="#buyingGuidesAccordion">
                    <div class="accordion-body">
                        <h5>Características esenciales:</h5>
                        <ul class="list-group list-group-flush mb-3">
                            <li class="list-group-item"><strong>Suela tipo espiga:</strong> Fundamental para pistas de césped artificial. Mejor agarre y menor desgaste.</li>
                            <li class="list-group-item"><strong>Refuerzos laterales:</strong> Protección para movimientos laterales constantes.</li>
                            <li class="list-group-item"><strong>Amortiguación:</strong> Especialmente en el talón, para absorber impactos.</li>
                            <li class="list-group-item"><strong>Puntera reforzada:</strong> Protege de arrastres y golpes contra la malla.</li>
                        </ul>
                        <div class="alert alert-warning">
                            <strong><i class="bi bi-exclamation-triangle me-2"></i>Importante:</strong> Nunca uses zapatillas de running. Necesitas zapatillas específicas de pádel o tenis.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Guía de Ropa -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#ropa">
                        <i class="bi bi-circle-fill text-primary me-2" style="font-size: 0.5rem;"></i>
                        Equipación y ropa técnica
                    </button>
                </h2>
                <div id="ropa" class="accordion-collapse collapse" data-bs-parent="#buyingGuidesAccordion">
                    <div class="accordion-body">
                        <h5>Tejidos y características:</h5>
                        <ul class="list-group list-group-flush mb-3">
                            <li class="list-group-item"><strong>Tejidos transpirables:</strong> Poliéster con tecnología Dry-Fit, Climalite o similar.</li>
                            <li class="list-group-item"><strong>Protección UV:</strong> Para juego al aire libre, busca UPF 50+.</li>
                            <li class="list-group-item"><strong>Ajuste:</strong> Ni muy apretado ni muy holgado. Libertad de movimiento.</li>
                            <li class="list-group-item"><strong>Shorts/Faldas:</strong> Con bolsillos internos para pelotas.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Guía de Accesorios -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#accesorios">
                        <i class="bi bi-circle-fill text-primary me-2" style="font-size: 0.5rem;"></i>
                        Accesorios esenciales
                    </button>
                </h2>
                <div id="accesorios" class="accordion-collapse collapse" data-bs-parent="#buyingGuidesAccordion">
                    <div class="accordion-body">
                        <h5>Imprescindibles:</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <h6><i class="bi bi-briefcase me-2"></i>Paletero/Mochila</h6>
                                        <p class="small mb-0">Compartimentos térmicos para proteger palas. Capacidad 2-3 palas mínimo.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <h6><i class="bi bi-hand-index me-2"></i>Overgrips</h6>
                                        <p class="small mb-0">Mejoran el agarre y absorben el sudor. Cambiar cada 5-10 partidos.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <h6><i class="bi bi-shield-check me-2"></i>Protector de pala</h6>
                                        <p class="small mb-0">Protege el marco de golpes. Prolonga la vida útil de la pala.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <h6><i class="bi bi-watch me-2"></i>Muñequeras</h6>
                                        <p class="small mb-0">Absorben el sudor y previenen lesiones de muñeca.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Guías de Tallas -->
    <div id="size-guides" class="mb-5">
        <h2 class="mb-4"><i class="bi bi-rulers me-2"></i>Guías de Tallas</h2>
        
        <!-- Calzado -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-shoe-fill me-2"></i>Calzado</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered size-guide-table">
                        <thead>
                            <tr>
                                <th>EU</th>
                                <th>UK</th>
                                <th>US (Hombre)</th>
                                <th>US (Mujer)</th>
                                <th>CM</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>36</td><td>3.5</td><td>4</td><td>5.5</td><td>22.5</td></tr>
                            <tr><td>37</td><td>4</td><td>4.5</td><td>6</td><td>23</td></tr>
                            <tr><td>38</td><td>5</td><td>5.5</td><td>7</td><td>23.5</td></tr>
                            <tr><td>39</td><td>5.5</td><td>6</td><td>7.5</td><td>24.5</td></tr>
                            <tr><td>40</td><td>6.5</td><td>7</td><td>8.5</td><td>25</td></tr>
                            <tr><td>41</td><td>7</td><td>7.5</td><td>9</td><td>25.5</td></tr>
                            <tr><td>42</td><td>8</td><td>8.5</td><td>10</td><td>26.5</td></tr>
                            <tr><td>43</td><td>8.5</td><td>9</td><td>10.5</td><td>27</td></tr>
                            <tr><td>44</td><td>9.5</td><td>10</td><td>11.5</td><td>27.5</td></tr>
                            <tr><td>45</td><td>10</td><td>10.5</td><td>12</td><td>28.5</td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="alert alert-info mt-3">
                    <strong>Cómo medir tu pie:</strong> Coloca el pie sobre un papel, marca talón y punta, mide la distancia en cm.
                </div>
            </div>
        </div>

        <!-- Ropa -->
        <div class="row">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Camisetas (Hombre)</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm">
                            <thead><tr><th>Talla</th><th>Pecho (cm)</th><th>Cintura (cm)</th></tr></thead>
                            <tbody>
                                <tr><td>XS</td><td>86-91</td><td>71-76</td></tr>
                                <tr><td>S</td><td>91-96</td><td>76-81</td></tr>
                                <tr><td>M</td><td>96-102</td><td>81-86</td></tr>
                                <tr><td>L</td><td>102-109</td><td>86-94</td></tr>
                                <tr><td>XL</td><td>109-117</td><td>94-102</td></tr>
                                <tr><td>XXL</td><td>117-125</td><td>102-110</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Camisetas (Mujer)</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm">
                            <thead><tr><th>Talla</th><th>Pecho (cm)</th><th>Cintura (cm)</th></tr></thead>
                            <tbody>
                                <tr><td>XS</td><td>81-86</td><td>61-66</td></tr>
                                <tr><td>S</td><td>86-91</td><td>66-71</td></tr>
                                <tr><td>M</td><td>91-97</td><td>71-76</td></tr>
                                <tr><td>L</td><td>97-104</td><td>76-84</td></tr>
                                <tr><td>XL</td><td>104-112</td><td>84-92</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Consejos de Juego -->
    <div id="game-tips" class="mb-5">
        <h2 class="mb-4"><i class="bi bi-trophy me-2"></i>Consejos de Juego</h2>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-lightning-charge text-warning me-2"></i>Para Principiantes</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i>Enfócate en el control antes que la potencia</li>
                            <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i>Mantén la posición de espera entre golpes</li>
                            <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i>Comunícate constantemente con tu compañero</li>
                            <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i>Practica el saque, es fundamental</li>
                            <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i>Observa a jugadores más experimentados</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-star-fill text-warning me-2"></i>Para Avanzados</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i>Varía la velocidad y altura de tus golpes</li>
                            <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i>Trabaja los ángulos y efectos</li>
                            <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i>Domina la bandeja y el víbora</li>
                            <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i>Mejora tu juego de red</li>
                            <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i>Estudia las tácticas de pareja</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mantenimiento de Equipamiento -->
    <div class="card bg-light">
        <div class="card-body">
            <h4 class="mb-3"><i class="bi bi-tools me-2"></i>Mantenimiento de tu Equipamiento</h4>
            <div class="row">
                <div class="col-md-4">
                    <h6><i class="bi bi-wrench text-primary me-2"></i>Pala</h6>
                    <ul class="small">
                        <li>Limpiar después de cada uso</li>
                        <li>Guardar en paletero térmico</li>
                        <li>Evitar temperaturas extremas</li>
                        <li>Cambiar grip regularmente</li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6><i class="bi bi-shoe-fill text-primary me-2"></i>Calzado</h6>
                    <ul class="small">
                        <li>Limpiar la suela con cepillo</li>
                        <li>Airear después de cada uso</li>
                        <li>Reemplazar cuando la suela esté lisa</li>
                        <li>Usar calcetines técnicos</li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6><i class="bi bi-backpack text-primary me-2"></i>Paletero</h6>
                    <ul class="small">
                        <li>Vaciar después de cada sesión</li>
                        <li>Limpiar compartimentos</li>
                        <li>Revisar cremalleras y costuras</li>
                        <li>Airear regularmente</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Smooth scroll para enlaces internos
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
</script>
@endsection
