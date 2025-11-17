<x-backend::layouts.master>
    <section class="content">
        <div class="container-fluid">
          <div class="row">
            <div class="col-12">
              <div class="card">
                <div class="card-header  d-flex justify-content-between">
                  <h2 class="card-title">Product List</h2><a role="button" class="btn btn-primary" href="{{route('admin.product.create')}}"  >Add Product </a>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                  <table id="example2" class="table table-bordered table-hover">
                    <thead>
                    <tr>
                      <th>Name</th>
                      <th>Category</th>
                      <th>Description</th>
                      <th>Image</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                      @forelse($products as $product)
                        <tr>
                          <td>{{ $product['title']}}</td>
                          <td>{{$product['category']['name']}}</td>
                          <td>{{ $product['description']}}</td>
                          <td><img src="{{ $product['image']}}" width="50" ></td>
                          <td>{{$product['status'] ==1 ?'Active':'Inactive'}}</td>
                          <td><button></td>
                        </tr>
                      @empty
                      <tr>
                          <td colspan="5" class="text-center">NO record found</td>
                      </tr>
                      @endforelse
                    </tfoot>
                  </table>
                </div>
                <!-- /.card-body -->
              </div>
              <!-- /.card -->
              <!-- /.card -->
            </div>
            <!-- /.col -->
          </div>
          <!-- /.row -->
        </div>
        <!-- /.container-fluid -->
      </section>
  
    <!-- /.content -->
</x-backend::layouts.master>
