<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F146 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l4 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = namespace\__loadI64($l2 + 136);
$l5 = (namespace\__loadI32($l0 + 88));
if ((!(($l5 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B16; }
$l2 = ((namespace\__loadI32($l2 + 128)) + ((($l5 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l6 = (namespace\__loadF64($l2 + 88));
$t5 = namespace\__loadF64($l0);
$l7 = $l6 + $t5;
$l8 = 0.0;
$l9 = (namespace\__loadF64($l2 + 80));
$l10 = (namespace\__loadF64($l2 + 64));
$l11 = (namespace\__loadF64($l2 + 48));
$l12 = (namespace\__loadF64($l2 + 32));
$l13 = 0.0;
$t10 = namespace\__loadF64($l0 + 16);
$t11 = namespace\__loadF64($l2 + 72);
$t12 = namespace\__loadF64($l2 + 56);
$t13 = ($t10 - $l6) - $t11;
$l6 = $t12;
$t14 = namespace\__loadF64($l2 + 40);
$l14 = ($t13 - $l6) - $t14;
if (((((int)(($l14 >= (0.0)))) === 0))) { goto B38; }
$l13 = $l14;
if ((($l14 != (0.0)))) { goto B38; }
$l13 = 0.0;
B38:
$l6 = $l6 + $l7;
$l7 = ((((namespace\__loadF64($l0 + 24)) - $l10) - $l9) - $l12) - $l11;
if (((((int)(($l7 >= (0.0)))) === 0))) { goto B54; }
$l8 = $l7;
if ((($l7 != (0.0)))) { goto B54; }
$l8 = 0.0;
B54:
if ((((\abs(((namespace\__loadF64($l1)) - $l6))) > (1.0E-9)))) { goto B65; }
$t22 = namespace\__loadF64($l1 + 8);
$t23 = namespace\__loadF64($l0 + 8);
if ((((\abs(($t22 - ($l12 + ($l10 + $t23))))) > (1.0E-9)))) { goto B65; }
if ((((\abs(((namespace\__loadF64($l1 + 16)) - $l13))) > (1.0E-9)))) { goto B65; }
if ((((\abs(((namespace\__loadF64($l1 + 24)) - $l8))) > (1.0E-9)))) { goto B65; }
$l2 = (namespace\__loadI32($l0 + 92));
if ((($l2 === 4294967295))) { goto B64; }
$l15 = (namespace\__loadI64($l3 + 8));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B64; }
$l1 = (namespace\__loadI32($l3));
if ((((namespace\__loadI64($l3 + 16)) !== 0))) { goto B89; }
namespace\__store24($l4 + 40, 0, $l15, $l1);
namespace\f148(($l4 + 40) & 0xFFFFFFFF, $l15, $l15, 3766435747);
$l1 = (namespace\__loadI32($l4 + 40));
$l15 = (namespace\__loadI64($l4 + 48));
namespace\__store24($l3, (namespace\__loadI64($l4 + 56)), $l15, $l1);
B89:
namespace\__storeI328((((($l1 + ((($l2 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF), 0);
goto B64;
B65:
$l15 = (F147::run($l0, $l3));
namespace\__storeI64($l4 + 32, (namespace\__loadI64($l1 + 24)));
namespace\__storeI64($l4 + 24, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l1)));
$l16 = (namespace\__loadI64($l3 + 8));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B15; }
$l2 = (namespace\__loadI32($l3));
if ((((namespace\__loadI64($l3 + 16)) !== 0))) { goto B127; }
namespace\__store24($l4 + 40, 0, $l16, $l2);
namespace\f148(($l4 + 40) & 0xFFFFFFFF, $l16, $l16, 3766435747);
$l2 = (namespace\__loadI32($l4 + 40));
$l16 = (namespace\__loadI64($l4 + 48));
namespace\__store24($l3, (namespace\__loadI64($l4 + 56)), $l16, $l2);
B127:
$l2 = ($l2 + (namespace\__mul32((($l15 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
namespace\__storeI328((($l2 + 112) & 0xFFFFFFFF), 1);
namespace\__copy($__bloodpdfEngineM, ($l2 + 113) & 0xFFFFFFFF, ($l4 + 1) & 0xFFFFFFFF, 39);
B64:
$__bloodpdfEngineG0 = ($l4 + 64) & 0xFFFFFFFF;
return;
B16:
namespace\f48(1883217873, 1);
namespace\__trap();
B15:
namespace\f48(1883217873, 113);
namespace\__trap();
}
}
