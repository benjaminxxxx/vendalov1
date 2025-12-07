<?php

use Livewire\Volt\Component;
use Livewire\Attributes\{Layout, Title};
use App\Services\User\UserAccessService;

new
    #[Layout('components.layouts.blank')]
    #[Title('Seleccionar Perfil')]
    class extends Component {
    // Inyección de dependencia (Laravel resuelve esto automáticamente)
    protected UserAccessService $service;

    // Estado del Wizard
    public $step = 1;

    // Datos
    public $cuentas = [];
    public $opcionesPerfiles = [];

    // Selecciones
    public $cuentaSeleccionada = '';
    public $perfilOpcionSeleccionada = '';

    public function boot(UserAccessService $service)
    {
        $this->service = $service;
    }

    public function mount()
    {
        $this->cuentas = $this->service->getUserAccounts(auth()->user());

        // Si solo hay una cuenta, seleccionarla automáticamente
        if (count($this->cuentas) === 1) {
            $this->cuentaSeleccionada = $this->cuentas->first()->id;
        }
    }

    public function avanzarPaso()
    {
        $this->validate(['cuentaSeleccionada' => 'required']);

        // Cargar opciones usando el servicio
        $this->opcionesPerfiles = $this->service->getProfileOptions(auth()->id(), $this->cuentaSeleccionada);

        // Resetear selección del siguiente paso
        $this->perfilOpcionSeleccionada = '';

        $this->step = 2;
    }

    public function retrocederPaso()
    {
        $this->step = 1;
        $this->opcionesPerfiles = [];
    }

    public function finalizar()
    {
        $this->validate(['perfilOpcionSeleccionada' => 'required']);

        $success = $this->service->setSessionAndRedirect(
            $this->perfilOpcionSeleccionada,
            $this->opcionesPerfiles,
            $this->cuentaSeleccionada
        );
        if ($success) {
            $this->redirectRoute('dashboard');
        }
    }
}; 
?>

<div>
    {{-- Estilos encapsulados dentro del componente --}}
    <style>
        .animate-fade-in-right {
            animation: fadeInRight 0.3s ease-out forwards;
        }

        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(10px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #d1d5db;
            border-radius: 4px;
        }
    </style>

    <div class="flex items-center justify-center min-h-[100vh] bg-gray-50 p-4">
        <!-- Card Container -->
        <div
            class="w-full max-w-md bg-white rounded-2xl shadow-xl overflow-hidden transition-all duration-300 ease-in-out relative">
            <!-- Header -->
            <div class="bg-indigo-600 px-6 py-4">
                <x-h2 class="text-white gap-2">
                    <i class="fa fa-circle-left"></i>
                    Acceso al Sistema
                </x-h2>
                <p class="text-indigo-200 text-xs mt-1">Paso {{ $step }} de 2</p>
            </div>

            <!-- Progress Bar -->
            <div class="w-full bg-gray-200 h-1">
                <div class="bg-indigo-400 h-1 transition-all duration-500 ease-out"
                    style="width: {{ $step === 1 ? '50%' : '100%' }}"></div>
            </div>

            <div class="p-8">
                <!-- PASO 1: SELECCIONAR CUENTA -->
                @if($step === 1)
                    <div class="space-y-6 animate-fade-in-right">
                        <div class="text-center">
                            <x-h3>Selecciona tu Cuenta</x-h3>
                            <x-subtitle>¿En qué empresa deseas trabajar hoy?</x-subtitle>
                        </div>

                        <div class="space-y-3">
                            @forelse($cuentas as $cuenta)
                                <x-select-card wire:model.live="cuentaSeleccionada" :value="$cuenta->id"
                                    label="{{ $cuenta->nombre }}" />
                            @empty
                                <div class="text-center text-red-500 py-4">No tienes cuentas asignadas.</div>
                            @endforelse
                        </div>

                        <x-button wire:click="avanzarPaso" x-bind:disabled="!cuentaSeleccionadaAlpine" class="w-full">
                            Siguiente <i class="fa fa-chevron-right"></i>
                        </x-button>

                    </div>
                @endif

                <!-- PASO 2: SELECCIONAR PERFIL/SUCURSAL -->
                @if($step === 2)
                    {{-- x-data y @entangle permanecen iguales --}}
                    <div x-data="{ perfilSeleccionadoAlpine: @entangle('perfilOpcionSeleccionada') }"
                        class="space-y-6 animate-fade-in-right">

                        <div class="text-center">
                            <x-h3>Define tu Rol</x-h3>
                            <x-subtitle>Selecciona el perfil y la sucursal</x-subtitle>
                        </div>

                        <div class="max-h-60 overflow-y-auto pr-1 space-y-3 custom-scrollbar">
                            @forelse($opcionesPerfiles as $op)
                                <x-select-card wire:model.live="perfilOpcionSeleccionada" :value="$op['id']"
                                    :label="$op['texto']" />
                            @empty
                                <x-message-warning value="No hay perfiles disponibles para esta cuenta." />
                            @endforelse
                        </div>

                        {{-- El bloque de botones permanece igual, ya optimizado --}}
                        <div class="flex gap-3 pt-2 justify-end">
                            <x-button wire:click="retrocederPaso" variant="secondary">
                                Atrás
                            </x-button>

                            <x-button wire:click="finalizar" x-bind:disabled="!perfilSeleccionadoAlpine">
                                Ingresar <i class="fa fa-chevron-right"></i>
                            </x-button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <x-loading wire:loading />
</div>