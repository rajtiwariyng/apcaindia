   <script type="text/javascript">
        $( document ).ready(function() {
   $(".pagination a").addClass("intro");
});
   </script>

         <div class="table-responsive">
                    <table class="table">
                      <thead>
                        <th>S.N.</th>
                        <th>Page URL</th>
                        <th>SEO Title</th>
                        <th>Description</th>
                        <th>Updated</th>
                        <th>Action</th>
                      </thead>
                      @forelse($bannerifo as $row)
                      @php
                        $titleLen = mb_strlen((string) $row->seo_title);
                        $descLen = mb_strlen((string) $row->seo_desc);
                        $path = $row->url_slug === '/' ? '/' : '/'.$row->url_slug;
                      @endphp
                      <tr>
                        <td>{{ $bannerifo->firstItem() + $loop->index }}</td>
                        <td><a href="{{ url($path) }}" target="_blank" rel="noopener">{{ $path }}</a>
                          @if($row->page_name && $row->page_name !== $row->url_slug)<br><small>{{ $row->page_name }}</small>@endif</td>
                        <td>{{ $row->seo_title }}<br>
                          <small style="color: {{ $titleLen === 0 || $titleLen > 60 ? '#c0392b' : '#27ae60' }}">{{ $titleLen }} chars{{ $titleLen > 60 ? ' (long; Google shows ~60)' : '' }}</small></td>
                        <td>{{ \Illuminate\Support\Str::limit((string) $row->seo_desc, 90) }}<br>
                          <small style="color: {{ $descLen === 0 || $descLen > 160 ? '#c0392b' : '#27ae60' }}">{{ $descLen === 0 ? 'missing' : $descLen.' chars'.($descLen > 160 ? ' (long; Google shows ~160)' : '') }}</small></td>
                        <td>{{ $row->updated_at ?: $row->created_at }}</td>
                        <td>
                          <div class="editDlt">
                            <a href="{{ url('/admin/seo/create/'.$row->id) }}" title="Edit">
                            <img src="{{ url('/') }}/admin_assets/img/Vedit.png" alt="Edit"></a>
                          </div>
                        </td>
                      </tr>
                      @empty
                      <tr><td></td><td></td><td><h5>No record found.</h5></td><td></td><td></td><td></td></tr>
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
