 <div class="modal fade" id="showCustomer{{ $category->id }}" tabindex="-1" aria-labelledby="showCustomerLabel"
     aria-hidden="true">
     <div class="modal-dialog">
         <form action="{{ route('category.index') }}"></form>
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title" id="showCustomerLabel">Category Details</h5>
                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
             </div>
             <div class="modal-body">
                 <p><strong>Name:</strong> {{ $category->name }}</p>
                 <p><strong>Description:</strong>{{ $category->dec }}</p>
                 <p><strong>Is Active:</strong> {{ $category->is_active ? 'Active' : 'In-Active' }}</p>
             </div>
             <div class="modal-footer">
                 <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Close</button>
             </div>
         </div>
     </div>
 </div>
