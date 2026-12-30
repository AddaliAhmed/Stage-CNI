<?php
    ob_start();
?>
<a href="../controller/cycle.php"><button>إضافة دورة تكوينية</button></a>
<a href="../controller/formateur.php"><button>إضافة مكون</button></a>
<a href="../controller/participant.php"><button>إضافة مشارك</button></a>
<a href="../controller/listeParticipants.php"><button>قائمة المشاركين</button></a>
<a href="../controller/deconnexion.php"><button>تسجيل خروج</button></a>
<?php
    $title = "Fiche Incription Arabe";
    $contenu = ob_get_clean();
    $titre = "<h1><center>التصرف في المنظومة</center></h1>";
    include "layout.php";
?>