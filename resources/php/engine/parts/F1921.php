<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1921 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0;
$l3 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\__zero24($l3 + 88);
namespace\__storeI64($l3 + 64, 0);
namespace\__storeI64($l3 + 72, 0);
namespace\__storeI64($l3 + 80, 0);
namespace\f704(($l3 + 40) & 0xFFFFFFFF, $l1);
$l4 = (namespace\__loadI64($l3 + 56));
$l5 = (namespace\__loadI64($l3 + 48));
$l6 = $l5;
$l7 = (namespace\__loadI32($l3 + 40));
$l1 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B27; }
$t4 = namespace\__loadF64($l2);
$t5 = namespace\__loadF64($l2 + 8);
$t6 = namespace\__loadF64($l2 + 16);
$t7 = namespace\__loadF64($l2 + 24);
F1079::run(($l3 + 8) & 0xFFFFFFFF, $l1, $t4, $t5, $t6, $t7);
if ((((namespace\__loadI328U($l3 + 8)) !== 1))) { goto B37; }
$l8 = (namespace\__loadF64($l3 + 24));
$l9 = (namespace\__loadF64($l3 + 16));
$t13 = ((namespace\__loadI328U($l3 + 32)) + 4294967295) & 0xFFFFFFFF;
if ($t13 === 0) { goto B49; } elseif ($t13 === 1) { goto B48; } elseif ($t13 === 2) { goto B47; } else { goto B37; }
B49:
namespace\__storeF64((namespace\f74(($l3 + 88) & 0xFFFFFFFF, 8, 2052502799)), (($l9 < (0.0))) ? (0.0) : $l9);
$l10 = 0;
goto B45;
B48:
namespace\__storeI64((namespace\f74(($l3 + 88) & 0xFFFFFFFF, 8, 2052502799)), 0);
$l10 = 0;
if (((((int)(($l8 < (0.0)))) === 0))) { goto B46; }
goto B45;
B47:
namespace\__storeF64((namespace\f74(($l3 + 88) & 0xFFFFFFFF, 8, 2052502799)), $l9);
B46:
$l10 = (F1054::run($l8));
B45:
namespace\__storeI3216((namespace\f74(($l3 + 64) & 0xFFFFFFFF, 2, 2052502799)), $l10);
B37:
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
B27:
namespace\f344($l7, $l5, $l4);
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l3 + 104)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l3 + 96)));
namespace\__storeI64($l0, (namespace\__loadI64($l3 + 88)));
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l3 + 64)));
namespace\__storeI64($l0 + 32, (namespace\__loadI64($l3 + 72)));
namespace\__storeI64($l0 + 40, (namespace\__loadI64($l3 + 80)));
$__bloodpdfEngineG0 = ($l3 + 112) & 0xFFFFFFFF;
}
}
