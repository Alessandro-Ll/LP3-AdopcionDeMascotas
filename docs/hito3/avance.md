# Tabla de Avance del Proyecto — Hito 3 (75%)

**Proyecto:** Plataforma de Adopción de Mascotas (Huellas Huánuco)  
**Cálculo:** $\text{Avance Total} = \sum (\text{Peso} \times \text{Cumplimiento})$  

| Funcionalidad | Peso | Cumplimiento | Aporte | Estado / Justificación | Commit o PR |
| :--- | :---: | :---: | :---: | :--- | :--- |
| **1. Registro e inicio de sesión con roles** (Login, registro, logout y middleware `CheckRole`) | 15% | 100% | **15%** | Completado y verificado para los 3 roles (`admin`, `refugio`, `adoptante`). | `feat: implementa auth y roles` |
| **2. Catálogo público y filtros** (Listado general, filtro por especie y ficha detallada) | 15% | 100% | **15%** | Completado con consultas dinámicas a MySQL y diseño responsivo. | `feat: catalogo y filtro especie` |
| **3. Módulo del Adoptante** (Formulario de solicitud con validación e historial de estados) | 15% | 100% | **15%** | Completado de extremo a extremo con persistencia en `solicitud_adopcions`. | `feat: modulo solicitudes cliente` |
| **4. Módulo del Refugio (CRUD Mascotas)** (Crear, editar, listar, cambiar estado y eliminar) | 20% | 100% | **20%** | Completado con panel de métricas KPI y formularios validados. | `feat: crud mascotas refugio` |
| **5. Módulo del Administrador** (Supervisión global y aprobación/rechazo de solicitudes) | 10% | 100% | **10%** | Completado; al aprobar una solicitud actualiza automáticamente el estado de la mascota. | `feat: panel admin aprobaciones` |
| **6. Coordinación de visitas y entrevistas (RF12)** (Agenda de citas presenciales/virtuales) | 15% | 0% | **0%** | Pendiente (programado para el 30% restante - Entrega final). | Pendiente |
| **7. Notificaciones y reportes estadísticos (RF14)** (Alertas internas y exportación de reportes) | 10% | 0% | **0%** | Pendiente (programado para el 30% restante - Entrega final). | Pendiente |
| **TOTAL** | **100%** | — | **75%** | **Cumple con el mínimo exigido (≥ 70%)** | PR #1 a `main` |