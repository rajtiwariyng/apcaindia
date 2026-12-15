   <script type="text/javascript">
        $( document ).ready(function() {
   $(".pagination a").addClass("intro");
});      
   </script>

         <div class="table-responsive">
                    <table class="table">
                      <thead>
                        <th>S.N.</th>                        
                        <th>Caption&nbsp;</th>                        
                        <th>&nbsp;Category</th>
                        <th>&nbsp;Image</th>                        
                        <th>Action</th>
                        <th>Status</th>
                      </thead>
                      <?php 

                      $i = max(1, (int) $galleryinfo->firstItem()); // numbering continues across pages
                      $sn=0;
                      if(count($galleryinfo)>0)
                      { 
                      ?>
                      @foreach($galleryinfo as $dataresult)

                   <?php
                      $status=$dataresult->status;
                      $sn++;
                      if($status=="1")
                       {
                        $stts="checked"; 
                                                    
                        }
                       else 
                        {
                         $stts="";
                                                   
                         }
                  $category=$dataresult->category;
                  $caption=$dataresult->caption;
                  

                 ?>
                      <tr>
                       <td> {{$i}} </td>
                       <td> {{$caption}} </td>
                         
                      <td> {{$category}} </td>

                        <td>
                          @if($category=='videos' && $dataresult->videourl)
                            <img src="https://img.youtube.com/vi/{{$dataresult->videourl}}/mqdefault.jpg" style="width: 130px;height: 70px;object-fit:cover" alt="YouTube video"> <small>Video</small>
                          @else
                            <img src="{{url('/')}}/assets/upload/photogallery/<?php echo $dataresult->image;?>" style="width: 130px;height: 70px;">
                          @endif
                        </td>                       
                         
                         <td>                         
                        <div class="editDlt">                       
                          <a href="{{url('/')}}/admin/gallery/creategallery/<?php echo $dataresult->uniqueid;?>" title="Edit details">
                          <i class="fa fa-pencil admin-action admin-action-edit" title="Edit"></i><span class="sr-only">Edit</span></a>

                          <a href="javascript:void(0)" onclick="deletefunction('<?php echo $dataresult->uniqueid;?>')"><i class="fa fa-trash-o admin-action admin-action-delete" title="Delete"></i><span class="sr-only">Delete</span></a>
                          </div>
                        </td>
                        <td>
                         <label class="switch">
                            <input type="checkbox" <?php echo $stts;?> onchange="check_status('<?php echo $dataresult->uniqueid;?>')" id="check_box_<?php echo $dataresult->uniqueid;?>">
                            <span class="sliderswitch round"></span>
                          </label>
                        </td>
                      </tr>
                      <?php $i++ ;?>
                      @endforeach
                      <?php
                       }
                       else
                       {?>
                          
                       <tr><td></td><td></td><td></td><td><h5>No record found.</h5></td><td></td></tr>
                    <?php } ?>
                     
                    </table>
                  </div>             
               <div class="text-center tmsPagination">
               <nav>
                    {{ $galleryinfo->links() }}
                  </nav>    
               
                </div>
            <?php session()->forget('search'); ?>