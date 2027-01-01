<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2069 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if ((($l1 <= 3999))) { goto B12; }
F1595::run(($l3 + 8) & 0xFFFFFFFF, $l1);
$l4 = (namespace\__loadI64($l3 + 24));
$l5 = (namespace\__loadI64($l3 + 16));
$l1 = (namespace\__loadI32($l3 + 12));
$l2 = (namespace\__loadI32($l3 + 8));
goto B11;
B12:
$l4 = 0;
namespace\__zero24($l3 + 56);
$l6 = ($l2 & 1) ? 0 : 32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 13))) { goto B34; }
$l7 = ((($l4 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF;
$l2 = (namespace\__loadI3216U((($l7 + 1229064) & 0xFFFFFFFF)));
$l8 = ($l7 + 1093147) & 0xFFFFFFFF;
$l9 = ($l7 + 1093148) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 < $l2))) { goto B33; }
$t8 = namespace\__loadI328U($l8);
namespace\f99(($l3 + 56) & 0xFFFFFFFF, $t8 | $l6);
$l7 = (namespace\__loadI328U($l9));
if ((($l7 === 32))) { goto B48; }
namespace\f99(($l3 + 56) & 0xFFFFFFFF, $l7 | $l6);
B48:
$l1 = ($l1 - $l2) & 0xFFFFFFFF;
continue 1;
}
B34:
F264::run(($l3 + 32) & 0xFFFFFFFF, ($l3 + 56) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l3 + 48));
$l5 = (namespace\__loadI64($l3 + 40));
$l1 = (namespace\__loadI32($l3 + 36));
$l2 = (namespace\__loadI32($l3 + 32));
goto B11;
B33:
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
continue 1;
}
B11:
namespace\__storeI32($l0, $l2);
namespace\__storeI32($l0 + 4, $l1);
namespace\__storeI64($l0 + 8, $l5);
namespace\__storeI64($l0 + 16, $l4);
$__bloodpdfEngineG0 = ($l3 + 80) & 0xFFFFFFFF;
}
}
