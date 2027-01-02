<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2538 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$t1 = ((namespace\__loadI328U($l0)) + 4294967291) & 0xFFFFFFFF;
if ($t1 === 0) { goto B8; } elseif ($t1 === 1) { goto B7; } else { goto B6; }
B8:
if ((((namespace\__loadI64($l0 + 24)) === 0))) { goto B6; }
$l2 = (namespace\__loadI64($l0 + 16));
if ((($l2 !== 0))) { goto B16; }
$l0 = ($l0 + 8) & 0xFFFFFFFF;
namespace\__zero24($l0);
goto B6;
B16:
$t6 = namespace\__loadI32($l0 + 8);
namespace\f2422(($l1 + 8) & 0xFFFFFFFF, $t6, $l2, $l2, 48, 8, 1);
$l2 = (namespace\__loadI64($l1 + 8));
$l3 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l1 + 24)));
namespace\__storeI64($l0 + 16, $l3);
namespace\__storeI32($l0 + 12, 0);
namespace\__storeI6432($l0 + 8, $l2);
goto B6;
B7:
namespace\f115(($l0 + 8) & 0xFFFFFFFF);
B6:
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
}
}
