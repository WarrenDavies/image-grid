<head>
<style>
  .container {
    display:block;
    padding: 10px;
    font-family: sans-serif;
    margin: 0px auto 0px auto;
    align-items:center; justify-content:center;
  }
</style>
</head>
<body>



<div class="container">
  
  <div class="label">Image Grid</div>
  <div class="image-grid">
    <?php
      $row_length = 3;
      $col_length = 3;
    ?>
    <style>
      .image-grid {
        display: grid;
        grid-template-columns: repeat(3, 24px);
        grid-auto-rows: 24px;
        gap: 0px;
        overflow: auto;
        max-width: 100%;
        max-height: 90vh;
        border: 1px solid #333;
        background: #111;
      }

      .image-grid img {
        width: 24px;
        height: 24px;
        object-fit: cover;
        image-rendering: auto;
        display: block;
        padding: 0px;
        margin: 0px;
      }

      .label {
        color: #aaa;
        font-size: 12px;
        margin-bottom: 8px;
      }
    </style>
    <?php
      for ($y = 1; $y <= $row_length; $y++) {
          for ($x = 1; $x <= $col_length; $x++) {

              $i = str_pad((($y - 1) * 3) + $x, 4, "0", STR_PAD_LEFT);
              $src = "images/thumbs/{$i}.jpg";
              $full = "images/full/{$i}.jpg";

              echo "<img loading='lazy' src='{$src}' data-full='{$full}' class='grid-img'>";
          }
      }
    ?>
  </div>
  <div id="grid-modal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.9); align-items:center; justify-content:center;">
  <img id="grid-modal__item" style="max-width:95vw; max-height:95vh;" />
  <script>
    document.querySelectorAll('.grid-img').forEach(img => {
    img.addEventListener('click', () => {
        const modal = document.getElementById('grid-modal');
        const modalImg = document.getElementById('grid-modal__item');

        modalImg.src = img.dataset.full;
        modal.style.display = 'flex';
    });
    });

    document.getElementById('grid-modal').addEventListener('click', () => {
    document.getElementById('grid-modal').style.display = 'none';
    });
    </script>
</div>
</div>


</body>