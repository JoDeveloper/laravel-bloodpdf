<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F13 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l2 = 0;
$l3 = 0;
$l4 = 0;
if (($l1 & 1)) { goto B6; }
$l1 = ($l1) ? $l1 : 1098296;
$l2 = (namespace\__loadI32($l1));
$l3 = (namespace\__loadI32($l1 + 4));
$l4 = ($l1 + $l2) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l4)) !== 1))) { goto B5; }
if ((((namespace\__loadI32($l4)) !== 3293697))) { goto B5; }
$l1 = (namespace\__loadI32($l4 + 4));
namespace\__storeI32(0 + 1295348, $l0);
namespace\__storeI32(0 + 1295352, $l3);
namespace\__storeI32(0 + 1295356, $l1);
namespace\__storeI32(0 + 1295360, 0);
namespace\__storeI32(0 + 1295364, 2);
namespace\__trap();
B6:
namespace\__storeI32(0 + 1295348, $l0);
namespace\__storeI32(0 + 1295352, 4294967295);
namespace\__storeI32(0 + 1295356, $l1 >> (1 & 31));
namespace\__storeI32(0 + 1295360, 0);
namespace\__storeI32(0 + 1295364, 2);
namespace\__trap();
B5:
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = $l1;
$l1 = ($l2 + 1) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l4 + $l2) & 0xFFFFFFFF))))) { continue 1; }
break;
}
namespace\__storeI32(0 + 1295348, $l0);
namespace\__storeI32(0 + 1295352, $l3);
namespace\__storeI32(0 + 1295356, $l4);
namespace\__storeI32(0 + 1295360, $l2);
namespace\__storeI32(0 + 1295364, 2);
namespace\__trap();
}
}
