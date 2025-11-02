import Sortable from 'sortablejs';

document.addEventListener('DOMContentLoaded', () => {
    const tbody = document.querySelector('#tasks tbody');

    if(tbody)
    {
        new Sortable(tbody, {
            animation: 160,
            onEnd(evt) {
                const order = [];
                tbody.querySelectorAll('tr').forEach((row, i) => {
                    order.push({ id: row.dataset.id, priority: row.dataset.priority});
                });

                let changed_item = {}

                order.forEach((order_item,index) => {
                    if(evt.item.dataset.id === order_item.id){

                        switch (index) {
                            case 0:
                                order_item.priority =  order[1].priority;
                                if(order_item.priority >1)
                                {
                                    order_item.priority--;
                                }
                                break;
                            case order.length-1:
                                order_item.priority =  order[order.length-2].priority;
                                if(order_item.priority < 10)
                                {
                                    order_item.priority++;
                                }
                                break;
                            default:
                                order_item.priority =  order[index+1].priority;
                                if(order_item.priority+1 != order[index-1].priority)
                                {
                                    order_item.priority--;
                                }
                                break;
                        }

                        let row = document.querySelector('tr[data-id="'+order_item.id+'"]');
                        row.querySelector('td').textContent = order_item.priority;

                        changed_item.id = order_item.id;
                        changed_item.priority = order_item.priority;
                    }
                });

                fetch(reorder_url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrf_token
                    },
                    body: JSON.stringify({ id: changed_item.id, priority: changed_item.priority })
                });
            }
        });
    }
});