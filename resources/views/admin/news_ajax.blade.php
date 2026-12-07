   <script type="text/javascript">
        $( document ).ready(function() {
   $(".pagination a").addClass("intro");
});
   </script>

         <div class="table-responsive">
                    <table class="table">
                      <thead>
                        <th>S.N.</th>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Date</th>
                        <th>Action</th>
                        <th>Status</th>
                      </thead>
                      @forelse($bannerifo as $row)
                      <tr>
                        <td>{{ $bannerifo->firstItem() + $loop->index }}</td>
                        <td>@if($row->image)<img src="{{ url('assets/upload/news/'.rawurlencode($row->image)) }}" alt="" style="width:80px;height:50px;object-fit:cover">@endif</td>
                        <td>{{ $row->title }}<br>
                          <small>@if($row->pdf) PDF: {{ $row->pdf }} @elseif($row->external_url) Link: {{ \Illuminate\Support\Str::limit($row->external_url, 60) }} @else Own page: /news/{{ $row->slug }} @endif
                          @if($row->status != 1) (not published)@endif</small></td>
                        <td>{{ $row->category }}@if($row->source)<br><small>{{ $row->source }}</small>@endif</td>
                        <td>{{ $row->news_date ? \Carbon\Carbon::parse($row->news_date)->format('d M Y') : '' }}</td>
                        <td>
                          <div class="editDlt">
                            <a href="{{ url('/admin/news/create/'.$row->uniqueid) }}" title="Edit details">
                            <img src="{{ url('/') }}/admin_assets/img/Vedit.png" alt="Edit"></a>
                            <a href="javascript:void(0)" onclick="deletefunction('{{ $row->uniqueid }}')"><img src="{{ url('/') }}/admin_assets/img/delete.png" alt="Delete" title="Delete"></a>
                          </div>
                        </td>
                        <td>
                          <label class="switch">
                            <input type="checkbox" {{ $row->status == 1 ? 'checked' : '' }} onchange="check_status('{{ $row->uniqueid }}')" id="check_box_{{ $row->uniqueid }}">
                            <span class="sliderswitch round"></span>
                          </label>
                        </td>
                      </tr>
                      @empty
                      <tr><td></td><td></td><td><h5>No news yet. Click "Add news" to publish the first one.</h5></td><td></td><td></td><td></td><td></td></tr>
                      @endforelse
                    </table>
                  </div>
               <div class="text-center tmsPagination">
               <nav>
                    <ul class="pagination justify-content-end">
                        {{ $bannerifo->links() }}
                    </ul>
                  </nav>
                </div>
            <?php session()->forget('search'); ?>
