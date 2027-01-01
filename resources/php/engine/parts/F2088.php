<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2088 {
public static function run($l0, $l1, $l2) {
$l5 = 0;
$l3 = (namespace\__loadI32($l1));
$t1 = namespace\__loadI32($l2);
$l4 = ($l3 + $t1) & 0xFFFFFFFF;
if ((($l4 < $l3))) { goto B4; }
$l3 = (namespace\__loadI32($l1 + 4));
$t4 = namespace\__loadI32($l2 + 4);
$l5 = ($l3 + $t4) & 0xFFFFFFFF;
if ((($l5 < $l3))) { goto B3; }
$l1 = (namespace\__loadI32($l1 + 8));
$t7 = namespace\__loadI32($l2 + 8);
$l2 = ($l1 + $t7) & 0xFFFFFFFF;
if ((($l2 < $l1))) { goto B2; }
namespace\__storeI32($l0 + 8, $l2);
namespace\__storeI32($l0 + 4, $l5);
namespace\__storeI32($l0, $l4);
return;
B4:
namespace\f45(1117064094, 1);
namespace\__trap();
B3:
namespace\f45(1117064094, 6);
namespace\__trap();
B2:
namespace\f45(1117064094, 11);
namespace\__trap();
}
}
