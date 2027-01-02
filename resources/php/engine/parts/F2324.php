<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2324 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0;
$l1 = ($__bloodpdfEngineG0 - 496) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F2328::run(($l1 + 8) & 0xFFFFFFFF, $l0);
if ((((namespace\__loadI328U($l1 + 8)) === 0))) { goto B15; }
namespace\__copy($__bloodpdfEngineM, ($l1 + 208) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF, 192);
$t2 = namespace\__loadI64($l0 + 1592);
$l2 = (namespace\__loadI32($l1 + 292));
if ((!(($l2 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B14; }
$t5 = namespace\__loadI64($l0 + 2328);
$l3 = (namespace\__loadI32($l1 + 296));
if ((!(($l3 ^ \PHP_INT_MIN) < ($t5 ^ \PHP_INT_MIN)))) { goto B13; }
$l4 = (namespace\__loadI64($l0 + 4848));
$l2 = ((namespace\__loadI32($l0 + 1584)) + ((($l2 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t10 = namespace\__loadI32($l0 + 2320);
namespace\__copy($__bloodpdfEngineM, ($l1 + 400) & 0xFFFFFFFF, ($t10 + ((($l3 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF, 96);
$l5 = (namespace\__loadF64($l1 + 480));
$l6 = (namespace\__loadF64($l1 + 448));
if ((($l4 === 0))) { goto B41; }
if ((($l6 > (0.0)))) { goto B41; }
if ((($l5 > (0.0)))) { goto B41; }
if ((((namespace\__loadI328U($l2 + 3059)) === 1))) { goto B41; }
if (((namespace\__loadI328U($l2 + 3062)))) { goto B41; }
if ((((namespace\__loadI328U($l2 + 3111)) === 0))) { goto B40; }
B41:
$l7 = (namespace\__loadF64($l1 + 376));
namespace\__storeI64($l1 + 376, 0);
$l8 = (namespace\__loadF64($l1 + 384));
namespace\__storeI64($l1 + 384, 0);
$t24 = namespace\__loadF64($l1 + 368);
namespace\__storeF64($l1 + 368, $l8 + ($l7 + $t24));
B40:
$t25 = namespace\__loadF64($l1 + 360);
F2430::run(($l1 + 208) & 0xFFFFFFFF, $t25);
$l7 = 0.0;
$t26 = namespace\__loadF64($l1 + 464);
$t27 = namespace\__loadF64($l1 + 432);
$l8 = $t26 + $t27;
$l6 = $l6 + ($l5 + $l8);
$t28 = namespace\__loadF64($l1 + 224);
$t29 = namespace\__loadF64($l1 + 488);
$t30 = namespace\__loadF64($l1 + 472);
$t31 = namespace\__loadF64($l1 + 456);
$t32 = namespace\__loadF64($l1 + 440);
$l5 = ((($t28 - $t29) - $t30) - $t31) - $t32;
$l3 = ($l1 + 432) & 0xFFFFFFFF;
$l9 = ($l1 + 464) & 0xFFFFFFFF;
$t33 = namespace\__loadF64($l1 + 368);
$t34 = namespace\__loadF64($l1 + 216);
$l8 = ($t33 - $t34) - $l8;
if (((((int)(($l8 >= (0.0)))) === 0))) { goto B82; }
$l7 = $l8;
if ((($l8 != (0.0)))) { goto B82; }
$l7 = 0.0;
B82:
$t37 = namespace\__loadF64($l1 + 352);
$t38 = F991::run(0, $l2, $l7, $l5, $t37, $l3, $l9);
namespace\__storeF64($l1 + 232, $l6 + $t38);
F2329::run($l0, ($l1 + 208) & 0xFFFFFFFF);
$t39 = namespace\__loadI32($l1 + 240);
$t40 = namespace\__loadI64($l1 + 248);
$t41 = namespace\__loadI64($l1 + 256);
F2330::run($t39, $t40, $t41);
B15:
$__bloodpdfEngineG0 = ($l1 + 496) & 0xFFFFFFFF;
return;
B14:
namespace\f48(1765459685, 1);
namespace\__trap();
B13:
namespace\f48(1765459685, 10);
namespace\__trap();
}
}
