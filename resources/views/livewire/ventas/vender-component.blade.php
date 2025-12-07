<div x-data="AppVender" class="flex min-h-[calc(100vh-40px)] overflow-hidden gap-5">

    {{-- Área izquierda --}}
    <div class="flex-1 flex flex-col shadow-lg rounded-2xl bg-white dark:bg-gray-900 overflow-hidden p-2 md:p-4 lg:p-8">

        @include('livewire.ventas.partials.buscador')

        <div class="flex-1 min-h-0 overflow-y-auto mt-5">
            @include('livewire.ventas.partials.resultado-productos')
        </div>
    </div>

    {{-- Carrito --}}
    <div class="w-100 bg-gray-50 shadow-lg rounded-2xl dark:bg-gray-800 overflow-y-auto">
        @include('livewire.ventas.partials.carrito')
    </div>

    @include('partials.requiere-sucursal-trait')
    @include('livewire.ventas.partials.detalle-venta')
</div>


@script
<script>
    Alpine.data('AppVender', () => ({
        productos: @js($productos),        // todos los productos
        productosFiltrados: [],            // los que se muestran
        carrito: @entangle('carrito'),
        pagos: [],
        tiposPago: {
            efectivo: "Efectivo",
            yape: "Yape / Plin",
            transferencia: "Transferencia",
        },

        // Cálculo total carrito
        get totalCarrito() {
            return this.carrito?.reduce((acc, item) => acc + Number(item.precio_final ?? 0), 0).toFixed(2)
        },

        // Total pagado por métodos
        get totalPagado() {
            return this.pagos.reduce((acc, p) => acc + Number(p.monto ?? 0), 0).toFixed(2)
        },

        // Vuelto
        get vuelto() {
            return (this.totalPagado - this.totalCarrito).toFixed(2)
        },

        // Métodos de pago
        agregarPago() {
            this.pagos.push({ tipo: "efectivo", monto: 0 })
        },
        eliminarPago(index) {
            this.pagos.splice(index, 1)
        },

        busqueda: "",
        filtros: {
            incluirEliminados: false,
            incluirVendidos: false,
            incluirAlquilados: false,
            incluirBaja: false,
        },

        init() {

            this.$watch('busqueda', () => this.filtrar());
            this.$watch('filtros', () => this.filtrar(), { deep: true });
            this.$wire.on('limpiarCarrito', () => {
                this.resetCarrito();
                this.resetPagos();
            });

            this.filtrar();
            this.agregarPago();
        },
        resetCarrito() {
            this.carrito = [];
            this.total = 0;
        },

        resetPagos() {
            this.pagos = [];
            this.agregarPago(); // agrega 1 pago vacío
        },

        filtrar() {
            const texto = this.busqueda.toLowerCase().trim();

            this.productosFiltrados = this.productos.filter(p => {

                // 1. FILTROS POR ESTADO
                if (p.estado === 'vendido' && !this.filtros.incluirVendidos) return false;
                if (p.estado === 'alquilado' && !this.filtros.incluirAlquilados) return false;
                if (p.estado === 'baja' && !this.filtros.incluirBaja) return false;
                if (p.deleted_at !== null && !this.filtros.incluirEliminados) return false;

                // 2. BÚSQUEDA GENERAL EN MUCHOS CAMPOS
                if (!texto) return true;

                const campos = [
                    p.descripcion,
                    p.codigo_unico,
                    p.marca,
                    p.modelo,
                    p.tipo_producto,
                    p.categoria,
                    p.tag,
                    p.genero,
                    p.material,
                    p.color,
                    p.color_secundario,
                    p.talla,
                    p.talla_numero,
                    p.condicion_fisica,
                    p.estado,
                    p.ubicacion_tienda,
                    p.motivo_baja,
                    p.notas_internas,
                    p.precio_alquiler_sugerido
                ];

                return campos.some(campo =>
                    campo && campo.toString().toLowerCase().includes(texto)
                );
            });
        },
        vender(producto) {

            // evitar duplicados
            if (this.carrito.some(p => p.id === producto.id)) {
                return;
            }

            const copia = JSON.parse(JSON.stringify(producto));
            copia.precio_final = Number(producto.precio_venta) || 0;

            this.carrito.push(copia);
        },

        // -------------------------
        //  eliminar del carrito
        // -------------------------
        quitarDelCarrito(index) {
            this.carrito.splice(index, 1);
        },

        confirmarVenta() {
            $wire.dispatch("procesarVentaConfirmada", {
                detalle: this.carrito,
                pagos: this.pagos,
                total: this.totalCarrito,
                vuelto: this.vuelto,
            });
        },
        procesarVenta() {

            const totalPagadoNum = Number(this.totalPagado);
            const totalCarritoNum = Number(this.totalCarrito);

            console.log(totalPagadoNum, totalCarritoNum);

            if (totalPagadoNum < totalCarritoNum) {
                alert("El total pagado no alcanza el total de la venta.");
                return;
            }

            $wire.set('mostrarResumenVenta', true);
        }

    }));
</script>
@endscript