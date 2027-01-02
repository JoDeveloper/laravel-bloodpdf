<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F142 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l5 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = (namespace\__loadI32($l0 + 88));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B15; }
$l2 = ($l2 + ((($l6 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l7 = (namespace\__loadF64($l2 + 88));
$t3 = namespace\__loadF64($l0);
$l8 = $l7 + $t3;
$l9 = 0.0;
$l10 = (namespace\__loadF64($l2 + 80));
$l11 = (namespace\__loadF64($l2 + 64));
$l12 = (namespace\__loadF64($l2 + 48));
$l13 = (namespace\__loadF64($l2 + 32));
$l14 = 0.0;
$t8 = namespace\__loadF64($l0 + 16);
$t9 = namespace\__loadF64($l2 + 72);
$t10 = namespace\__loadF64($l2 + 56);
$t11 = ($t8 - $l7) - $t9;
$l7 = $t10;
$t12 = namespace\__loadF64($l2 + 40);
$l15 = ($t11 - $l7) - $t12;
if (((((int)(($l15 >= (0.0)))) === 0))) { goto B35; }
$l14 = $l15;
if ((($l15 != (0.0)))) { goto B35; }
$l14 = 0.0;
B35:
$l7 = $l7 + $l8;
$l8 = ((((namespace\__loadF64($l0 + 24)) - $l11) - $l10) - $l13) - $l12;
if (((((int)(($l8 >= (0.0)))) === 0))) { goto B51; }
$l9 = $l8;
if ((($l8 != (0.0)))) { goto B51; }
$l9 = 0.0;
B51:
if ((((\abs(((namespace\__loadF64($l1)) - $l7))) > (1.0E-9)))) { goto B62; }
$t20 = namespace\__loadF64($l1 + 8);
$t21 = namespace\__loadF64($l0 + 8);
if ((((\abs(($t20 - ($l13 + ($l11 + $t21))))) > (1.0E-9)))) { goto B62; }
if ((((\abs(((namespace\__loadF64($l1 + 16)) - $l14))) > (1.0E-9)))) { goto B62; }
if ((((\abs(((namespace\__loadF64($l1 + 24)) - $l9))) > (1.0E-9)))) { goto B62; }
$l2 = (namespace\__loadI32($l0 + 92));
if ((($l2 === 4294967295))) { goto B61; }
$l3 = (namespace\__loadI64($l4 + 8));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B61; }
$l1 = (namespace\__loadI32($l4));
if ((((namespace\__loadI64($l4 + 16)) !== 0))) { goto B86; }
namespace\__store24($l5 + 40, 0, $l3, $l1);
namespace\f144(($l5 + 40) & 0xFFFFFFFF, $l3, $l3, 3766435747);
$l1 = (namespace\__loadI32($l5 + 40));
$l3 = (namespace\__loadI64($l5 + 48));
namespace\__store24($l4, (namespace\__loadI64($l5 + 56)), $l3, $l1);
B86:
namespace\__storeI328((($l1 + ((($l2 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 112, 0);
goto B61;
B62:
$l3 = (F143::run($l0, $l4));
namespace\__storeI64($l5 + 32, (namespace\__loadI64($l1 + 24)));
namespace\__storeI64($l5 + 24, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l5 + 16, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l5 + 8, (namespace\__loadI64($l1)));
$l16 = (namespace\__loadI64($l4 + 8));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B14; }
$l2 = (namespace\__loadI32($l4));
if ((((namespace\__loadI64($l4 + 16)) !== 0))) { goto B124; }
namespace\__store24($l5 + 40, 0, $l16, $l2);
namespace\f144(($l5 + 40) & 0xFFFFFFFF, $l16, $l16, 3766435747);
$l2 = (namespace\__loadI32($l5 + 40));
$l16 = (namespace\__loadI64($l5 + 48));
namespace\__store24($l4, (namespace\__loadI64($l5 + 56)), $l16, $l2);
B124:
$l2 = ($l2 + (namespace\__mul32((($l3 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
namespace\__storeI328($l2 + 112, 1);
namespace\__copy($__bloodpdfEngineM, ($l2 + 113) & 0xFFFFFFFF, ($l5 + 1) & 0xFFFFFFFF, 39);
B61:
$__bloodpdfEngineG0 = ($l5 + 64) & 0xFFFFFFFF;
return;
B15:
namespace\f48(1883217873, 1);
namespace\__trap();
B14:
namespace\f48(1883217873, 113);
namespace\__trap();
}
}
