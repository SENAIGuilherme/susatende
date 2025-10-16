// Gerenciador de Notificações
class NotificationManager {
    static initialize() {
        this.setupEventListeners();
        this.updateNotificationBadge();
    }

    static setupEventListeners() {
        // Marcar como lida
        document.addEventListener('click', function(e) {
            if (e.target.closest('.marcar-como-lida')) {
                e.preventDefault();
                const button = e.target.closest('.marcar-como-lida');
                const notificationId = button.getAttribute('data-id');
                NotificationManager.marcarComoLida(notificationId);
            }
        });

        // Marcar como não lida
        document.addEventListener('click', function(e) {
            if (e.target.closest('.marcar-como-nao-lida')) {
                e.preventDefault();
                const button = e.target.closest('.marcar-como-nao-lida');
                const notificationId = button.getAttribute('data-id');
                NotificationManager.marcarComoNaoLida(notificationId);
            }
        });

        // Excluir notificação
        document.addEventListener('click', function(e) {
            if (e.target.closest('.excluir-notificacao')) {
                e.preventDefault();
                const button = e.target.closest('.excluir-notificacao');
                const notificationId = button.getAttribute('data-id');
                
                if (confirm('Tem certeza que deseja excluir esta notificação?')) {
                    NotificationManager.excluirNotificacao(notificationId);
                }
            }
        });
    }

    static async marcarComoLida(notificationId) {
        try {
            const response = await fetch(`/notificacoes/${notificationId}/marcar-como-lida`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            const data = await response.json();
            
            if (data.success) {
                // Atualizar a interface
                const notificationItem = document.querySelector(`[data-id="${notificationId}"]`).closest('.notification-item');
                notificationItem.classList.remove('notification-unread');
                
                // Atualizar botão
                const button = notificationItem.querySelector('.marcar-como-lida');
                button.className = 'notification-action-btn marcar-como-nao-lida';
                button.setAttribute('title', 'Marcar como não lida');
                button.innerHTML = '<i class="fas fa-eye-slash"></i> Não lida';
                
                // Remover indicador
                const indicator = notificationItem.querySelector('.notification-indicator');
                if (indicator) {
                    indicator.remove();
                }
                
                this.updateNotificationBadge();
                this.showToast('Notificação marcada como lida', 'success');
            }
        } catch (error) {
            console.error('Erro ao marcar notificação como lida:', error);
            this.showToast('Erro ao marcar notificação como lida', 'error');
        }
    }

    static async marcarComoNaoLida(notificationId) {
        try {
            const response = await fetch(`/notificacoes/${notificationId}/marcar-como-nao-lida`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            const data = await response.json();
            
            if (data.success) {
                // Atualizar a interface
                const notificationItem = document.querySelector(`[data-id="${notificationId}"]`).closest('.notification-item');
                notificationItem.classList.add('notification-unread');
                
                // Atualizar botão
                const button = notificationItem.querySelector('.marcar-como-nao-lida');
                button.className = 'notification-action-btn btn-primary marcar-como-lida';
                button.setAttribute('title', 'Marcar como lida');
                button.innerHTML = '<i class="fas fa-eye"></i> Marcar lida';
                
                // Adicionar indicador
                if (!notificationItem.querySelector('.notification-indicator')) {
                    const indicator = document.createElement('div');
                    indicator.className = 'notification-indicator';
                    notificationItem.appendChild(indicator);
                }
                
                this.updateNotificationBadge();
                this.showToast('Notificação marcada como não lida', 'success');
            }
        } catch (error) {
            console.error('Erro ao marcar notificação como não lida:', error);
            this.showToast('Erro ao marcar notificação como não lida', 'error');
        }
    }

    static async excluirNotificacao(notificationId) {
        try {
            const response = await fetch(`/notificacoes/${notificationId}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            const data = await response.json();
            
            if (data.success) {
                // Remover da interface
                const notificationItem = document.querySelector(`[data-id="${notificationId}"]`).closest('.notification-item');
                notificationItem.style.opacity = '0';
                notificationItem.style.transform = 'translateX(100%)';
                
                setTimeout(() => {
                    notificationItem.remove();
                    
                    // Verificar se não há mais notificações
                    const remainingNotifications = document.querySelectorAll('.notification-item');
                    if (remainingNotifications.length === 0) {
                        location.reload(); // Recarregar para mostrar estado vazio
                    }
                }, 300);
                
                this.updateNotificationBadge();
                this.showToast('Notificação excluída com sucesso', 'success');
            }
        } catch (error) {
            console.error('Erro ao excluir notificação:', error);
            this.showToast('Erro ao excluir notificação', 'error');
        }
    }

    static async updateNotificationBadge() {
        try {
            const response = await fetch('/notificacoes/contar-nao-lidas');
            const data = await response.json();
            
            const badge = document.getElementById('notificationBadge');
            if (badge) {
                if (data.count > 0) {
                    badge.textContent = data.count;
                    badge.classList.remove('notification-badge-hidden');
                } else {
                    badge.classList.add('notification-badge-hidden');
                }
            }
        } catch (error) {
            console.error('Erro ao atualizar badge de notificações:', error);
        }
    }

    static showToast(message, type = 'info') {
        // Criar toast se não existir
        let toastContainer = document.querySelector('.toast-container');
        if (!toastContainer) {
            toastContainer = document.createElement('div');
            toastContainer.className = 'toast-container';
            toastContainer.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                z-index: 9999;
            `;
            document.body.appendChild(toastContainer);
        }

        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.style.cssText = `
            background: ${type === 'success' ? '#28a745' : type === 'error' ? '#dc3545' : '#17a2b8'};
            color: white;
            padding: 12px 20px;
            border-radius: 4px;
            margin-bottom: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transform: translateX(100%);
            transition: transform 0.3s ease;
        `;
        toast.textContent = message;

        toastContainer.appendChild(toast);

        // Animar entrada
        setTimeout(() => {
            toast.style.transform = 'translateX(0)';
        }, 10);

        // Remover após 3 segundos
        setTimeout(() => {
            toast.style.transform = 'translateX(100%)';
            setTimeout(() => {
                if (toast.parentNode) {
                    toast.parentNode.removeChild(toast);
                }
            }, 300);
        }, 3000);
    }
}

// Exportar para uso global
window.NotificationManager = NotificationManager;

// Auto-inicializar quando o DOM estiver pronto
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => NotificationManager.initialize());
} else {
    NotificationManager.initialize();
}