/**
 * JavaScript para el panel de administración
 * Maneja la lógica del CRUD de medicamentos
 */

class AdminPanel {
    constructor() {
        this.apiUrl = '../php/medicamentos.php';
        this.authUrl = '../php/auth.php';
        this.medicamentos = [];
        
        this.initializeElements();
        this.bindEvents();
        this.checkAuth();
        this.loadMedicamentos();
        this.updateDashboard();
    }

    initializeElements() {
        // Elementos generales
        this.sidebarToggle = document.getElementById('sidebarToggle');
        this.sidebar = document.querySelector('.admin-sidebar');
        this.pageTitle = document.getElementById('pageTitle');
        this.adminUsername = document.getElementById('adminUsername');
        this.logoutBtn = document.getElementById('logoutBtn');
        
        // Secciones
        this.sections = {
            dashboard: document.getElementById('dashboardSection'),
            medicamentos: document.getElementById('medicamentosSection'),
            pedidos: document.getElementById('pedidosSection'),
            usuarios: document.getElementById('usuariosSection'),
            configuracion: document.getElementById('configuracionSection')
        };
        
        // Dashboard
        this.totalMedicamentos = document.getElementById('totalMedicamentos');
        this.totalPedidosHoy = document.getElementById('totalPedidosHoy');
        this.totalUsuarios = document.getElementById('totalUsuarios');
        this.totalStockBajo = document.getElementById('totalStockBajo');
        
        // Medicamentos
        this.medicamentosTable = document.getElementById('medicamentosTable').querySelector('tbody');
        this.addMedicamentoBtn = document.getElementById('addMedicamentoBtn');
        
        // Modal
        this.medicamentoModal = document.getElementById('medicamentoModal');
        this.modalTitle = document.getElementById('modalMedicamentoTitle');
        this.medicamentoForm = document.getElementById('medicamentoForm');
        this.medicamentoId = document.getElementById('medicamentoId');
        this.nombreInput = document.getElementById('nombre');
        this.precioInput = document.getElementById('precio');
        this.stockInput = document.getElementById('stock');
        this.descripcionInput = document.getElementById('descripcion');
        this.cancelMedicamentoBtn = document.getElementById('cancelMedicamentoBtn');
        this.saveMedicamentoBtn = document.getElementById('saveMedicamentoBtn');
        this.closeModal = document.querySelector('#medicamentoModal .close');
    }

    bindEvents() {
        // Toggle sidebar
        this.sidebarToggle.addEventListener('click', () => {
            this.sidebar.classList.toggle('collapsed');
            document.querySelector('.admin-main').classList.toggle('expanded');
        });

        // Navegación
        document.querySelectorAll('.sidebar-nav a').forEach(link => {
            if (link.id !== 'logoutBtn') {
                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    const section = link.getAttribute('data-section');
                    this.showSection(section);
                });
            }
        });

        // Cerrar sesión
        this.logoutBtn.addEventListener('click', (e) => {
            e.preventDefault();
            this.logout();
        });

        // Agregar medicamento
        this.addMedicamentoBtn.addEventListener('click', () => {
            this.openMedicamentoModal();
        });

        // Modal
        this.closeModal.addEventListener('click', () => {
            this.closeMedicamentoModal();
        });

        this.cancelMedicamentoBtn.addEventListener('click', () => {
            this.closeMedicamentoModal();
        });

        // Guardar medicamento
        this.medicamentoForm.addEventListener('submit', (e) => {
            e.preventDefault();
            this.saveMedicamento();
        });

        // Cerrar modal al hacer clic fuera
        window.addEventListener('click', (e) => {
            if (e.target === this.medicamentoModal) {
                this.closeMedicamentoModal();
            }
        });
    }

    showSection(sectionName) {
        // Ocultar todas las secciones
        Object.values(this.sections).forEach(section => {
            section.classList.remove('active');
        });
        
        // Mostrar la sección seleccionada
        if (this.sections[sectionName]) {
            this.sections[sectionName].classList.add('active');
            this.pageTitle.textContent = document.querySelector(`[data-section="${sectionName}"] span`).textContent;
        }
        
        // Actualizar el menú activo
        document.querySelectorAll('.sidebar-nav a').forEach(link => {
            link.classList.remove('active');
        });
        document.querySelector(`[data-section="${sectionName}"]`).classList.add('active');
    }

    async checkAuth() {
        try {
            const response = await fetch(this.authUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'action=check'
            });
            
            const data = await response.json();
            
            if (!data.logged_in) {
                window.location.href = 'login.html';
            } else {
                this.adminUsername.textContent = 'admin'; // Podríamos obtenerlo de la sesión
            }
        } catch (error) {
            console.error('Error verificando autenticación:', error);
            window.location.href = 'login.html';
        }
    }

    async logout() {
        try {
            await fetch(this.authUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'action=logout'
            });
            
            window.location.href = 'login.html';
        } catch (error) {
            console.error('Error al cerrar sesión:', error);
        }
    }

    async loadMedicamentos() {
        try {
            const response = await fetch(this.apiUrl);
            const data = await response.json();
            
            if (data.success) {
                this.medicamentos = data.data;
                this.renderMedicamentos();
            } else {
                throw new Error(data.error || 'Error al cargar medicamentos');
            }
        } catch (error) {
            console.error('Error:', error);
            this.showError('Error al cargar medicamentos. Recarga la página.');
        }
    }

    renderMedicamentos() {
        this.medicamentosTable.innerHTML = '';
        
        this.medicamentos.forEach(med => {
            const row = document.createElement('tr');
            
            row.innerHTML = `
                <td>${med.id}</td>
                <td>${med.nombre}</td>
                <td>${parseFloat(med.precio).toFixed(2)}</td>
                <td>${med.stock}</td>
                <td>${med.descripcion || '-'}</td>
                <td class="actions">
                    <button class="btn-edit" data-id="${med.id}">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn-delete" data-id="${med.id}">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            `;
            
            this.medicamentosTable.appendChild(row);
        });
        
        // Agregar eventos a los botones
        this.medicamentosTable.querySelectorAll('.btn-edit').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const id = e.currentTarget.getAttribute('data-id');
                this.editMedicamento(id);
            });
        });
        
        this.medicamentosTable.querySelectorAll('.btn-delete').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const id = e.currentTarget.getAttribute('data-id');
                this.deleteMedicamento(id);
            });
        });
    }

    openMedicamentoModal(medicamento = null) {
        if (medicamento) {
            this.modalTitle.textContent = 'Editar Medicamento';
            this.medicamentoId.value = medicamento.id;
            this.nombreInput.value = medicamento.nombre;
            this.precioInput.value = medicamento.precio;
            this.stockInput.value = medicamento.stock;
            this.descripcionInput.value = medicamento.descripcion || '';
        } else {
            this.modalTitle.textContent = 'Agregar Nuevo Medicamento';
            this.medicamentoForm.reset();
            this.medicamentoId.value = '';
        }
        
        this.medicamentoModal.style.display = 'block';
    }

    closeMedicamentoModal() {
        this.medicamentoModal.style.display = 'none';
    }

    async saveMedicamento() {
        const medicamento = {
            nombre: this.nombreInput.value,
            precio: this.precioInput.value,
            stock: this.stockInput.value,
            descripcion: this.descripcionInput.value
        };
        
        const id = this.medicamentoId.value;
        
        try {
            let response;
            
            if (id) {
                // Actualizar
                response = await fetch(`${this.apiUrl}?id=${id}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(medicamento)
                });
            } else {
                // Crear
                response = await fetch(this.apiUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(medicamento)
                });
            }
            
            const data = await response.json();
            
            if (data.success) {
                this.closeMedicamentoModal();
                this.loadMedicamentos();
                this.updateDashboard();
            } else {
                throw new Error(data.error || 'Error al guardar el medicamento');
            }
        } catch (error) {
            console.error('Error:', error);
            this.showError('Error al guardar el medicamento. Intenta nuevamente.');
        }
    }

    editMedicamento(id) {
        const medicamento = this.medicamentos.find(med => med.id == id);
        if (medicamento) {
            this.openMedicamentoModal(medicamento);
        }
    }

    async deleteMedicamento(id) {
        if (!confirm('¿Estás seguro de eliminar este medicamento?')) {
            return;
        }
        
        try {
            const response = await fetch(`${this.apiUrl}?id=${id}`, {
                method: 'DELETE'
            });
            
            const data = await response.json();
            
            if (data.success) {
                this.loadMedicamentos();
                this.updateDashboard();
            } else {
                throw new Error(data.error || 'Error al eliminar el medicamento');
            }
        } catch (error) {
            console.error('Error:', error);
            this.showError('Error al eliminar el medicamento. Intenta nuevamente.');
        }
    }

    updateDashboard() {
        this.totalMedicamentos.textContent = this.medicamentos.length;
        
        // Simular datos para el dashboard (en un sistema real, estos vendrían de la API)
        this.totalPedidosHoy.textContent = '0';
        this.totalUsuarios.textContent = '1'; // Solo el admin
        this.totalStockBajo.textContent = this.medicamentos.filter(med => med.stock < 10).length;
    }

    showError(message) {
        alert(message); // En un sistema real, usaríamos un modal o notificación
    }
}

// Inicializar la aplicación
document.addEventListener('DOMContentLoaded', () => {
    window.adminPanel = new AdminPanel();
});