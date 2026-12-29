import Alpine from 'alpinejs';
import Sortable from 'sortablejs';
import collapse from '@alpinejs/collapse';

Alpine.plugin(collapse);

/**
 * kanbanDrag — Alpine component driving SortableJS drag & drop with
 * optimistic UI.
 *
 * The card is moved visually under the cursor immediately; the drop is then
 * committed to the Livewire island via `this.$wire.move(...)` (Livewire 4
 * in-place updates — no page refresh, no flicker). On failure the server
 * state re-syncs on the next render.
 */
Alpine.data('kanbanDrag', () => ({
    sortable: null,
    draggingId: null,

    init() {
        this.sortable = Sortable.create(this.$refs.list, {
            group: 'kanban',
            dragClass: 'is-ghost',
            chosenClass: 'is-dragging',
            animation: 150,
            filter: '.no-drag',
            onStart: (evt) => {
                this.draggingId = evt.item.dataset.taskId;
            },
            onEnd: async (evt) => {
                const taskId = evt.item.dataset.taskId;
                this.draggingId = null;

                if (taskId === null || taskId === undefined) {
                    return;
                }

                try {
                    await this.$wire.move(taskId, evt.newIndex);
                } catch (error) {
                    console.error('Kanban move failed — state will resync on next render', error);
                }
            },
        });
    },

    destroy() {
        this.sortable?.destroy();
    },
}));

window.Alpine = Alpine;
