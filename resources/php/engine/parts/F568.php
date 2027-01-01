<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F568 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 6384) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$t0 = namespace\__loadI64($l1 + 736);
if ((!(($l4 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B18; }
$l7 = ($l1 + 472) & 0xFFFFFFFF;
$t2 = namespace\__loadI32($l1 + 728);
namespace\__copy($__bloodpdfEngineM, ($l6 + 3256) & 0xFFFFFFFF, ($t2 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F136::run(($l6 + 3256) & 0xFFFFFFFF);
$l8 = (namespace\__loadI328U($l6 + 6291));
$l9 = (namespace\__loadI328U($l6 + 4720));
if ((((namespace\__loadI64($l6 + 5848)) < 1))) { goto B30; }
namespace\f64(($l6 + 5832) & 0xFFFFFFFF);
B30:
namespace\__storeI64($l6 + 5836, 0);
namespace\__storeI32($l6 + 5832, 1098060);
namespace\__storeI64($l6 + 5844, 0);
$l10 = (namespace\__loadI328U($l6 + 6291));
namespace\__storeI32($l6 + 5852, 0);
namespace\__storeI328($l6 + 6291, (($l10 === 2)) ? 0 : $l10);
namespace\__copy($__bloodpdfEngineM, ($l6 + 24) & 0xFFFFFFFF, ($l6 + 3256) & 0xFFFFFFFF, 3128);
$l7 = (F140::run($l7, ($l6 + 24) & 0xFFFFFFFF));
$l11 = (namespace\__loadI64($l1 + 2432));
$l12 = $l3;
if ((!(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B17; }
$l10 = (namespace\__loadI32($l1 + 2424));
if ((((namespace\__loadI64($l1 + 2440)) !== 0))) { goto B53; }
namespace\__store24($l6 + 24, 0, $l11, $l10);
F569::run(($l6 + 24) & 0xFFFFFFFF, $l11, $l11, 1163095035);
$l10 = (namespace\__loadI32($l6 + 24));
$l11 = (namespace\__loadI64($l6 + 32));
namespace\__store24($l1 + 2424, (namespace\__loadI64($l6 + 40)), $l11, $l10);
B53:
namespace\__storeI32((($l10 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l7);
$l13 = (namespace\__loadI328U($l1 + 4701));
namespace\__storeI328($l1 + 4701, 1);
$l14 = 1.0;
$l15 = 1.0;
$l16 = (namespace\__loadF64($l1 + 4064));
if ((($l16 < (1.0)))) { goto B78; }
$l15 = 1.0;
if ((($l16 != $l16))) { goto B78; }
$l15 = $l16;
if ((($l16 != (1.0)))) { goto B78; }
$l15 = 1.0;
B78:
$l10 = 2096143 >> ($l8 & 31);
$l7 = (int)(($l9 === 0));
$l16 = (namespace\__loadF64($l1 + 4072));
if ((($l16 < (1.0)))) { goto B93; }
if ((($l16 != $l16))) { goto B93; }
$l14 = $l16;
if ((($l16 != (1.0)))) { goto B93; }
$l14 = 1.0;
B93:
$l10 = $l7 & $l10;
F298::run(($l6 + 3152) & 0xFFFFFFFF, $l1, $l2, $l3, $l15, $l14, $l5, 0, 0.0);
$l16 = (namespace\__loadF64($l6 + 3160));
$l15 = (namespace\__loadF64($l6 + 3152));
if ((((\abs($l15)) > (0.001)))) { goto B110; }
if (((((int)(((\abs($l16)) > (0.001)))) === 0))) { goto B109; }
B110:
F113::run($l1, ($l6 + 3152) & 0xFFFFFFFF, -$l15, -$l16);
B109:
if ((($l10 === 0))) { goto B120; }
F570::run(($l6 + 8) & 0xFFFFFFFF, ($l6 + 3152) & 0xFFFFFFFF, $l1, 0);
$l15 = (namespace\__loadF64($l6 + 16));
$l16 = (namespace\__loadF64($l6 + 8));
if (((((int)(($l15 > $l16))) === 0))) { goto B120; }
$t34 = namespace\__loadI64($l1 + 3160);
$l10 = (namespace\__loadI32($l6 + 3240));
if ((!(($l10 ^ \PHP_INT_MIN) < ($t34 ^ \PHP_INT_MIN)))) { goto B16; }
$l10 = ((namespace\__loadI32($l1 + 3152)) + ((($l10 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t38 = namespace\__loadF64($l10 + 72);
$t39 = namespace\__loadF64($l10 + 40);
$t40 = namespace\__loadF64($l10 + 56);
$t41 = $l15 - $l16;
$l15 = $t40;
$l14 = (namespace\__loadF64($l10 + 88));
$l17 = $t38 + (($t39 + ($t41 + $l15)) + $l14);
$t43 = namespace\__loadF64($l6 + 3168);
if (((((int)(($l17 < $t43))) === 0))) { goto B120; }
$t45 = namespace\__loadF64($l6 + 3152);
$l15 = $l15 + ($l14 + $t45);
if (((((int)(($l16 > ($l15 + (0.01))))) === 0))) { goto B148; }
F571::run($l1, ($l6 + 3152) & 0xFFFFFFFF, $l15 - $l16);
B148:
namespace\__storeF64($l6 + 3168, $l17);
B120:
$l11 = (namespace\__loadI64($l1 + 2432));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B15; }
$l10 = (namespace\__loadI32($l1 + 2424));
if ((((namespace\__loadI64($l1 + 2440)) !== 0))) { goto B163; }
namespace\__store24($l6 + 24, 0, $l11, $l10);
F569::run(($l6 + 24) & 0xFFFFFFFF, $l11, $l11, 1163095035);
$l10 = (namespace\__loadI32($l6 + 24));
$l12 = (namespace\__loadI64($l6 + 32));
namespace\__store24($l1 + 2424, (namespace\__loadI64($l6 + 40)), $l12, $l10);
B163:
namespace\__storeI32((($l10 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l4);
namespace\__storeI328($l1 + 4701, $l13);
namespace\__copy($__bloodpdfEngineM, $l0, ($l6 + 3152) & 0xFFFFFFFF, 104);
$__bloodpdfEngineG0 = ($l6 + 6384) & 0xFFFFFFFF;
return;
B18:
namespace\f48(581547517, 1);
namespace\__trap();
B17:
namespace\f48(581547517, 70);
namespace\__trap();
B16:
namespace\f48(581547517, 145);
namespace\__trap();
B15:
namespace\f48(581547517, 212);
namespace\__trap();
}
}
