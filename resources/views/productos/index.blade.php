<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Licoleria - Laravel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('copia-_1_.ico') }}" type="image/x-icon">
    <style>
        body { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
        
        /* Ocultar scrollbar en el catálogo para limpieza visual */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>

<body class="bg-gray-100 text-gray-800" 
      x-data="{ 
          // Lógica de Edición
          isEditModalOpen: false, 
          editProduct: {}, 
          editUrl: '', 
          openModal(product) {
              this.editProduct = product;
              this.editUrl = '{{ url('productos') }}/' + product.id; 
              this.isEditModalOpen = true;
          },

          // Lógica de Eliminación
          isDeleteModalOpen: false,
          deleteProduct: {},
          deleteUrl: '',
          openDeleteModal(product) {
              this.deleteProduct = product;
              this.deleteUrl = '{{ url('productos') }}/' + product.id;
              this.isDeleteModalOpen = true;
          },

          // Lógica del Catálogo
          isCatalogoOpen: false
      }">

    <div class="container mx-auto p-4 lg:p-8">
        
        <!-- Encabezado -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-6 bg-white p-5 rounded-xl shadow-sm border border-red-200">
            <div>
                <h1 class="text-2xl font-bold text-red-800">Productos para tu Licoleria - Laravel</h1>
                <p class="text-gray-500 text-sm">Administra tus productos</p>
            </div>
            <!-- BOTÓN CATÁLOGO -->
            <button @click="isCatalogoOpen = true" 
                    class="mt-3 md:mt-0 rounded-3xl border-2 border-red-700 bg-transparent px-3.5 py-2.5 text-sm font-semibold text-black inset-ring inset-ring-white/5 hover:bg-red-800 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white transition-all duration-300"> 
                Catalogo 
            </button>
        </div>

        <!-- Mensajes de Notificación -->
        @if ($message = Session::get('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-r shadow-sm flex items-center justify-between">
                <div>
                    <span class="font-bold">¡Excelente!</span> {{ $message }}
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            
            <!-- 1. FORMULARIO DE CREAR -->
            <div class="xl:col-span-1">
                <div class="mt-3 md:mt-0 mb-4 xl:mb-0">
                    <span class="bg-red-700 text-white px-3 py-1 rounded-lg font-semibold text-sm border border-indigo-100">
                        Total: {{ $productos->count() }} productos
                    </span>
                </div>
            
                <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-200 sticky top-4 mt-5">
                    <h2 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2 flex items-center gap-2">
                        <span class="bg-red-700 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs">＋</span>
                        Nuevo Producto
                    </h2>
                    
                    <form action="{{ route('productos.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Nombre</label>
                            <input type="text" name="name" class="w-full rounded-lg border-gray-300 border p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none bg-gray-50 focus:bg-white transition" placeholder="Ej. Red Label 3/4" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Descripción</label>
                            <textarea name="description" rows="2" class="w-full rounded-lg border-gray-300 border p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none bg-gray-50 focus:bg-white transition" placeholder="Detalles..."></textarea>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Precio ($)</label>
                                <input type="number" step="0.01" name="price" class="w-full rounded-lg border-gray-300 border p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none bg-gray-50 focus:bg-white transition" placeholder="0.00" required>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Stock</label>
                                <input type="number" name="stock" class="w-full rounded-lg border-gray-300 border p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none bg-gray-50 focus:bg-white transition" placeholder="0" required>
                            </div>
                        </div>
                        <button type="submit" class="w-full bg-red-700 hover:bg-red-800 text-white font-bold py-3 px-4 rounded-lg shadow-md hover:shadow-lg transition transform hover:-translate-y-0.5">
                            Guardar Producto
                        </button>
                    </form>
                </div>
            </div>

            <!-- 2. LISTA DE PRODUCTOS -->
            <div class="xl:col-span-2">
                
                <!-- A) VISTA MÓVIL (TARJETAS) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 md:hidden">
                    @forelse ($productos as $product)
                        <div class="bg-white p-5 rounded-xl shadow-md border border-gray-200 flex flex-col h-full">
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="font-bold text-lg text-gray-900 leading-tight">{{ $product->name }}</h3>
                                <span class="bg-green-100 text-green-800 text-xs font-bold px-2 py-1 rounded-full border border-green-200">
                                    ${{ number_format($product->price, 2) }}
                                </span>
                            </div>
                            <p class="text-gray-500 text-sm mb-4 flex-grow">{{ Str::limit($product->description, 50) }}</p>
                            
                            <div class="flex items-center justify-between text-sm text-gray-600 mb-4 bg-gray-50 p-2 rounded-lg">
                                <span>Stock disponible:</span>
                                <span class="font-bold {{ $product->stock > 0 ? 'text-gray-800' : 'text-red-600' }}">
                                    {{ $product->stock }}
                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-2 mt-auto">
                                <button @click='openModal(@json($product))' 
                                        class="bg-blue-50 text-blue-600 hover:bg-blue-100 py-2 rounded-lg text-sm font-semibold transition text-center">
                                    Editar
                                </button>
                                <button @click='openDeleteModal(@json($product))'
                                        class="w-full bg-red-50 text-red-600 hover:bg-red-100 py-2 rounded-lg text-sm font-semibold transition text-center">
                                    Borrar
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-10 bg-white rounded-xl shadow-sm">
                            <p class="text-gray-400">No hay productos en móvil</p>
                        </div>
                    @endforelse
                </div>

                <!-- B) VISTA ESCRITORIO (TABLA CLÁSICA) -->
                <div class="hidden md:block bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden mt-11">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Producto</th>
                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Precio</th>
                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Stock</th>
                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($productos as $product)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-gray-900">{{ $product->name }}</div>
                                        <div class="text-gray-400 text-xs">{{ Str::limit($product->description, 40) }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="text-green-600 font-bold bg-green-50 px-2 py-1 rounded text-sm">
                                            ${{ number_format($product->price, 2) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $product->stock > 0 ? 'bg-blue-100 text-blue-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $product->stock }} pzas.
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex justify-center items-center gap-3">
                                            <button @click='openModal(@json($product))' class="text-indigo-600 hover:text-indigo-900 font-medium text-sm hover:underline">
                                                Editar
                                            </button>
                                            <span class="text-gray-300">|</span>
                                            <button @click='openDeleteModal(@json($product))' class="text-red-600 hover:text-red-900 font-medium text-sm hover:underline">
                                                Borrar
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-10 text-center text-gray-500">
                                        Existencia vacía. ¡Agrega tu primer producto!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="p-4 bg-gray-50 border-t border-gray-200">
                        {{ $productos->links() }}
                    </div>
                </div>

            </div>
        </div>

        <!-- MODAL DE EDICIÓN -->
        <div x-show="isEditModalOpen" style="display: none;" 
             class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-900 bg-opacity-50 backdrop-blur-sm transition-opacity" @click="isEditModalOpen = false"></div>
                <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
                    <div class="bg-red-800 px-6 py-4 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-white">Editar Producto</h3>
                        <button @click="isEditModalOpen = false" class="text-white hover:text-indigo-200 text-2xl font-bold">&times;</button>
                    </div>
                    <form :action="editUrl" method="POST" class="p-6">
                        @csrf @method('PUT')
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nombre</label>
                                <input type="text" x-model="editProduct.name" name="name" class="w-full rounded-lg border-gray-300 border p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none bg-gray-50" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Descripción</label>
                                <textarea x-model="editProduct.description" name="description" rows="3" class="w-full rounded-lg border-gray-300 border p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none bg-gray-50"></textarea>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Precio</label>
                                    <input type="number" step="0.01" x-model="editProduct.price" name="price" class="w-full rounded-lg border-gray-300 border p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none bg-gray-50" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Stock</label>
                                    <input type="number" x-model="editProduct.stock" name="stock" class="w-full rounded-lg border-gray-300 border p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none bg-gray-50" required>
                                </div>
                            </div>
                        </div>
                        <div class="mt-6 flex justify-end gap-3 pt-4 border-t border-gray-100">
                            <button type="button" @click="isEditModalOpen = false" class="bg-white py-2 px-4 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50">Cancelar</button>
                            <button type="submit" class="bg-red-700 py-2 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white hover:bg-red-800 transition">Actualizar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- MODAL DE ELIMINACIÓN (TU DISEÑO PERSONALIZADO) -->
        <div x-show="isDeleteModalOpen" style="display: none;" 
             class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-center justify-center min-h-screen px-4 text-center sm:block sm:p-0">
                
                <!-- Fondo oscuro -->
                <div x-show="isDeleteModalOpen"
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                     class="fixed inset-0 bg-gray-900 bg-opacity-50 backdrop-blur-sm transition-opacity" 
                     @click="isDeleteModalOpen = false"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <!-- Contenido del Modal -->
                <div x-show="isDeleteModalOpen"
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                     class="inline-block align-bottom transform transition-all sm:my-8 sm:align-middle sm:max-w-md w-full">
                    
                    <!-- Tu diseño específico -->
                    <div class="flex flex-col gap-4 rounded-lg bg-white p-6 shadow-md outline outline-black/5 dark:bg-gray-800 text-left relative z-10">
                        <div class="flex items-start gap-4">
                            <!-- Ícono de Basura Rosa -->
                            <span class="inline-flex shrink-0 rounded-full border border-pink-300 bg-pink-100 p-2 dark:border-pink-300/10 dark:bg-pink-400/10">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 stroke-pink-700 dark:stroke-pink-500">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                </svg>
                            </span>
                            
                            <!-- Textos -->
                            <div>
                                <p class="text-gray-700 dark:text-gray-400">
                                    <span class="font-medium text-gray-950 dark:text-white">¿Estás seguro?</span>
                                    Estás a punto de eliminar a 
                                    <span class="font-bold text-gray-950 dark:text-white" x-text="deleteProduct.name"></span>.
                                </p>
                                <time class="mt-1 block text-gray-500 text-sm">Esta acción es permanente y no se puede deshacer.</time>
                            </div>
                        </div>

                        <!-- Botones de Acción -->
                        <div class="flex gap-3 justify-end mt-2">
                            <button @click="isDeleteModalOpen = false" 
                                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none">
                                Cancelar
                            </button>
                            
                            <form :action="deleteUrl" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-pink-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500">
                                    Sí, Eliminar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================== -->
        <!--  MODAL CATÁLOGO (COLLAGE CORREGIDO - SIN HUECOS)  -->
        <!-- ============================================== -->
        <div x-show="isCatalogoOpen" 
             style="display: none;"
             x-transition:enter="ease-out duration-500" x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="ease-in duration-300" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-90"
             class="fixed inset-0 z-[60] flex items-center justify-center p-4">
            
            <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" @click="isCatalogoOpen = false"></div>
            
            <div class="relative w-full max-w-6xl h-[85vh] overflow-y-auto no-scrollbar bg-black/40 backdrop-blur-xl border border-white/20 rounded-3xl shadow-2xl p-6 md:p-8">
                
                <button @click="isCatalogoOpen = false" class="absolute top-6 right-6 text-white/70 hover:text-white transition transform hover:rotate-90 z-10">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>

                <div class="text-center mb-10 relative z-0">
                    <h2 class="text-3xl md:text-5xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-red-400 to-yellow-200 drop-shadow-lg mb-4">
                        Nuestro Catálogo Exclusivo
                    </h2>
                    <p class="text-white/80 text-lg top-8">La mejor selección de licores para ti</p>
                </div>

                <!-- GRIDS SIN HUECOS: auto-rows-[180px] soluciona el espacio vacío -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 auto-rows-[180px]">
                    
                    <!-- Imagen Grande (Buchanans) - span 2x2 -->
                    <div class="col-span-2 row-span-2 relative group overflow-hidden rounded-2xl border border-white/10 shadow-lg">
                        <img src="{{ asset('img/buchanans.jpg') }}" class="w-full h-full object-cover transition duration-700 group-hover:scale-110 opacity-90 group-hover:opacity-100" alt="Buchanans">
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-4 translate-y-full group-hover:translate-y-0 transition duration-300">
                            <p class="text-white font-bold text-xl">Buchanan's Deluxe</p>
                        </div>
                    </div>

                    <!-- Imagen Vertical (Don Julio) - span 1x2 -->
                    <div class="col-span-1 row-span-2 relative group overflow-hidden rounded-2xl border border-white/10 shadow-lg">
                        <img src="{{ asset('img/don-julio.avif') }}" class="w-full h-full object-cover transition duration-700 group-hover:scale-110 opacity-90 group-hover:opacity-100" alt="Don Julio">
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-4 translate-y-full group-hover:translate-y-0 transition duration-300">
                            <p class="text-white font-bold text-xl">Don Julio Reposado</p>
                        </div>
                    </div>

                    <!-- Imagen (Red Label) -->
                    <div class="col-span-1 row-span-1 relative group overflow-hidden rounded-2xl border border-white/10 shadow-lg">
                        <img src="{{ asset('img/red-label.jpeg') }}" class="w-full h-full object-cover transition duration-700 group-hover:scale-110 opacity-90 group-hover:opacity-100" alt="Red Label">
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-4 translate-y-full group-hover:translate-y-0 transition duration-300">
                            <p class="text-white font-bold text-xl">Red Label</p>
                        </div>
                    </div>

                    <!-- Imagen (Jack Daniels) -->
                    <div class="col-span-1 row-span-1 relative group overflow-hidden rounded-2xl border border-white/10 shadow-lg">
                        <img src="{{ asset('img/jack.webp') }}" class="w-full h-full object-cover transition duration-700 group-hover:scale-110 opacity-90 group-hover:opacity-100" alt="Jack Daniels">
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-4 translate-y-full group-hover:translate-y-0 transition duration-300">
                            <p class="text-white font-bold text-xl">Jack Daniels Original</p>
                        </div>
                    </div>

                    <!-- Imagen Panorámica (1800) -->
                    <div class="col-span-2 row-span-1 relative group overflow-hidden rounded-2xl border border-white/10 shadow-lg">
                        <img src="{{ asset('img/1800.webp') }}" class="w-full h-full object-cover transition duration-700 group-hover:scale-110 opacity-90 group-hover:opacity-100" alt="1800 Cristalino">
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-4 translate-y-full group-hover:translate-y-0 transition duration-300">
                            <p class="text-white font-bold text-xl">1800 Añejo</p>
                        </div>
                    </div>

                    <!-- Imagen (Patron) -->
                    <div class="col-span-1 row-span-1 relative group overflow-hidden rounded-2xl border border-white/10 shadow-lg">
                        <img src="{{ asset('img/patron.webp') }}" class="w-full h-full object-cover transition duration-700 group-hover:scale-110 opacity-90 group-hover:opacity-100" alt="Patrón">
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-4 translate-y-full group-hover:translate-y-0 transition duration-300">
                            <p class="text-white font-bold text-xl">El Patrón Reposado</p>
                        </div>
                    </div>

                    <!-- Imagen Alta (7 Décadas) -->
                    <div class="col-span-1 row-span-2 relative group overflow-hidden rounded-2xl border border-white/10 shadow-lg">
                        <img src="{{ asset('img/7-decadas.jpg') }}" class="w-full h-full object-cover transition duration-700 group-hover:scale-110 opacity-90 group-hover:opacity-100" alt="7 Décadas">
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-4 translate-y-full group-hover:translate-y-0 transition duration-300">
                            <p class="text-white font-bold text-xl">7 Leguas Siete Décadas</p>
                        </div>
                    </div>

                    <!-- Imagen (Herradura) -->
                    <div class="col-span-1 row-span-1 relative group overflow-hidden rounded-2xl border border-white/10 shadow-lg">
                        <img src="{{ asset('img/herradura.jpg') }}" class="w-full h-full object-cover transition duration-700 group-hover:scale-110 opacity-90 group-hover:opacity-100" alt="Herradura">
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-4 translate-y-full group-hover:translate-y-0 transition duration-300">
                            <p class="text-white font-bold text-xl">Herradura Añejo</p>
                        </div>
                    </div>

                    <!-- Imagen Grande (Ultra) -->
                    <div class="col-span-2 row-span-1 relative group overflow-hidden rounded-2xl border border-white/10 shadow-lg">
                        <img src="{{ asset('img/ultra.jpg') }}" class="w-full h-full object-cover transition duration-700 group-hover:scale-110 opacity-90 group-hover:opacity-100" alt="Tequila Ultra">
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-4 translate-y-full group-hover:translate-y-0 transition duration-300">
                            <p class="text-white font-bold text-xl">Centenario Ultra</p>
                        </div>
                    </div>

                    <!-- Imagen (400 Conejos) -->
                     <div class="col-span-2 row-span-1 relative group overflow-hidden rounded-2xl border border-white/10 shadow-lg">
                        <img src="{{ asset('img/400-conejos.webp') }}" class="w-full h-full object-cover transition duration-700 group-hover:scale-110 opacity-90 group-hover:opacity-100" alt="400 Conejos">
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-4 translate-y-full group-hover:translate-y-0 transition duration-300">
                            <p class="text-white font-bold text-xl">Mezcal 400 Conejos</p>
                        </div>
                    </div>

                     <!-- Imagen (Jose Cuervo) -->
                     <div class="col-span-1 row-span-1 relative group overflow-hidden rounded-2xl border border-white/10 shadow-lg">
                        <img src="{{ asset('img/jose-cuervo.webp') }}" class="w-full h-full object-cover transition duration-700 group-hover:scale-110 opacity-90 group-hover:opacity-100" alt="Jose Cuervo">
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-4 translate-y-full group-hover:translate-y-0 transition duration-300">
                            <p class="text-white font-bold text-xl">Jose Cuervo Especial Reposado</p>
                        </div>
                    </div>

                    <!-- Imagen Vertical (Bacardi) -->
                    <div class="col-span-1 row-span-2 relative group overflow-hidden rounded-2xl border border-white/10 shadow-lg">
                        <img src="{{ asset('img/bacardi.jpg') }}" class="w-full h-full object-cover transition duration-700 group-hover:scale-110 opacity-90 group-hover:opacity-100" alt="Ron Bacardi">
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-4 translate-y-full group-hover:translate-y-0 transition duration-300">
                            <p class="text-white font-bold text-xl">Ron Bacardi</p>
                        </div>
                    </div>

                    <!-- Imagen (Havana) -->
                    <div class="col-span-1 row-span-1 relative group overflow-hidden rounded-2xl border border-white/10 shadow-lg">
                        <img src="{{ asset('img/havana.webp') }}" class="w-full h-full object-cover transition duration-700 group-hover:scale-110 opacity-90 group-hover:opacity-100" alt="Havana Club">
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-4 translate-y-full group-hover:translate-y-0 transition duration-300">
                            <p class="text-white font-bold text-xl">Havana Club</p>
                        </div>
                    </div>

                    <!-- Imagen (Smirnoff) -->
                     <div class="col-span-2 row-span-1 relative group overflow-hidden rounded-2xl border border-white/10 shadow-lg">
                        <img src="{{ asset('img/smirnoff.jpg') }}" class="w-full h-full object-cover transition duration-700 group-hover:scale-110 opacity-90 group-hover:opacity-100" alt="Smirnoff Tamarindo">
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-4 translate-y-full group-hover:translate-y-0 transition duration-300">
                            <p class="text-white font-bold text-xl">Smirnoff Tamarindo</p>
                        </div>
                    </div>
                </div>

                <div class="mt-8 text-center">
                    <button @click="isCatalogoOpen = false" class="px-8 py-3 bg-white/10 hover:bg-white/20 border border-white/30 rounded-full text-white font-semibold tracking-wide transition backdrop-blur-md">
                        Cerrar Catálogo
                    </button>
                </div>
            </div>
        </div>

    </div>
</body>
</html>