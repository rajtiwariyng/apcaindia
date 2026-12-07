   <script type="text/javascript">
        $( document ).ready(function() {
   $(".pagination a").addClass("intro");
});      
   </script>

         <div class="table-responsive">
                    <table class="table">
                      <thead>
                        <th>S.N.</th>
                        <th style="width: 200px">Title</th>
                        <th>Duration</th>
                        <th>Image</th>                       
                        <th>Manage Section</th>                       
                        <th>Download Flyer Count</th>                       
                        <th>Action</th>
                        <th>Status</th>
                      </thead>
                      <?php 

                      $i = max(1, (int) $bannerifo->firstItem()); // numbering continues across pages
                      $sn=0;
                      if(count($bannerifo)>0)
                      { 
                      ?>
                      @foreach($bannerifo as $dataresult)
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
                  $duration=$dataresult->duration;

                 ?>
                      <tr>
                       <td> {{$i}} </td>
                        <td>{{ $dataresult->title }}<br><small style="color:{{ !empty($dataresult->show_in_menu) ? '#27ae60' : '#999' }}">{{ !empty($dataresult->show_in_menu) ? 'In menu (#'.(int) $dataresult->menu_order.')'.($dataresult->status == 1 ? '' : ', hidden: unpublished') : 'Not in menu' }}</small></td>              
                      <td>
                      {{$duration}}
                    </td>


                        <!-- <td><?php // echo ucwords($dataresult->category);?></td> -->
                        <td><img src="{{url('/')}}/assets/upload/coursepage/<?php echo $dataresult->image;?>" style="width: 200px; height: 200px" ></td>                       
                         <td><a href="{{url('/')}}/admin/coursemodule/listing/<?php echo $dataresult->uniqueid;?>" class="btn btn-primary btn-xs">Manage</a></td>

                         <td>
                            {{ $dataresult->download_count ?? 0 }}
                        </td>  
                         <td>
                        
                        <div class="editDlt">                       
                          <a href="{{url('/')}}/admin/coursepage/create/<?php echo $dataresult->uniqueid;?>" title="Edit details">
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
                    {{ $bannerifo->links() }}
                  </nav>    
               
                </div>
            <?php session()->forget('search'); ?>