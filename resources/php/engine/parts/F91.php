<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F91 {
public static function run($l0, $l1, $l2, $l3, $l4) {
$l5 = 0;
$l6 = 0;
if (($l4)) { goto B3; }
namespace\__storeI32($l0 + 8, 0);
namespace\__storeI328($l0, 0);
return;
B3:
$l5 = (namespace\__loadI32($l1 + 20));
if ((($l5 >= $l4))) { goto B10; }
F90::run($l1, $l2, $l3, $l4);
$l5 = (namespace\__loadI32($l1 + 20));
if ((($l5 >= $l4))) { goto B10; }
namespace\__store24($l0 + 8, 0, 35, 1055263);
namespace\__storeI328($l0, 1);
return;
B10:
if ((($l4 >= 32))) { goto B28; }
$l2 = (namespace\__loadI32($l1 + 16));
namespace\__storeI32($l1 + 16, $l2 >> ($l4 & 31));
$l6 = ($l5 - $l4) & 0xFFFFFFFF;
if ((($l6 > $l5))) { goto B27; }
namespace\__storeI328($l0, 0);
namespace\__storeI32($l1 + 20, $l6);
namespace\__storeI32($l0 + 8, $l2 & (((4294967295 << ($l4 & 31)) & 0xFFFFFFFF) ^ 4294967295));
return;
B28:
F47::run(351518313, 33);
namespace\__trap();
B27:
namespace\f45(351518313, 48);
namespace\__trap();
}
}
