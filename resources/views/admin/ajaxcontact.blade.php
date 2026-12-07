{{-- Rows of Admin > Enquiries / Leads. Numbering continues across pages; "New" = last ContactEnquiryController::NEW_DAYS days. --}}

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
                      $i = method_exists($bannerifo, 'firstItem') ? (int) $bannerifo->firstItem() : 1;
                      $newSince = now()->subDays(\App\Http\Controllers\Admin\ContactEnquiryController::NEW_DAYS);
                      if(count($bannerifo)>0) { ?>
                      @foreach($bannerifo as $dataresult)
                      <tr>
                      <td> {{$i}} </td>
                      <td>{{ $dataresult->full_name }}@if($dataresult->created_at && $dataresult->created_at >= $newSince)<span class="badge-new">New</span>@endif</td>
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

                       <tr><td colspan="9" class="text-center"><h5>No enquiries match these filters.</h5></td></tr>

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
            