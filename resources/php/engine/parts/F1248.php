<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1248 {
public static function run($l0, $l1, $l2, $l3, $l4) {
$t1 = (((F1260::run($l2, $l3)) & 255) + 4294967295) & 0xFFFFFFFF;
if ($t1 === 0) { goto B5; } elseif ($t1 === 1) { goto B4; } elseif ($t1 === 2) { goto B3; } elseif ($t1 === 3) { goto B2; } else { goto B1; }
B5:
F1243::run($l0, $l1, $l2, $l3, $l4);
return;
B4:
F1244::run($l0, $l1, $l2, $l3);
return;
B3:
F1245::run($l0, $l1, $l2, $l3);
return;
B2:
F1246::run($l0, $l1, $l2, $l3);
return;
B1:
namespace\__store24($l0 + 8, 0, 24, 1052336);
namespace\__storeI328($l0, 1);
}
}
