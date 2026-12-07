   <script type="text/javascript">
        $( document ).ready(function() {
   $(".pagination a").addClass("intro");
});      
   </script>

         <div class="table-responsive">
                    <table class="table">
                      <thead>
                        <th>S.N.</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Date Time</th>
                        <th>Program</th>
                        <th>Form / Page</th>
                        <th>Question</th>
                        <th>Created At</th>
                      </thead>
                      <?php 
                      $i=1;
                      if(count($bannerifo)>0) { ?>
                      @foreach($bannerifo as $dataresult)
                      <tr>
                      <td> {{$i}} </td>
                      <td>{{ $dataresult->full_name }}</td>
                      <td>{{ $dataresult->email }}</td>
                      <td>{{ $dataresult->mobile }}</td>
                      <td>{{ $dataresult->date_time }}</td>
                      <td>{{ $dataresult->program }}</td>
                      <td>{{ $dataresult->page_name }}</td>
                      <td title="{{ $dataresult->questions }}">{{ \Illuminate\Support\Str::limit((string) $dataresult->questions, 80) }}</td>
                      <td>{{ $dataresult->created_at }}</td>
                      </tr>
                      <?php $i++ ;?>
                      @endforeach
                      <?php } else  { ?>                    

                       <tr><td></td><td></td><td><h5>No record found.</h5></td><td></td></tr>

                    <?php } ?>
                </table>
            </div>             

               <div class="text-center tmsPagination">
               <nav>
                  <ul class="pagination justify-content-end"> 
                    {{$bannerifo->links()}}
                    </ul>
                  </nav> 
              </div>
            <?php session()->forget('search'); ?>