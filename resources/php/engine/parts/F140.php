<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F140 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadF64($l1));
if ((($l3 != (0.0)))) { goto B21; }
if ((((namespace\__loadF64($l1 + 8)) != (0.0)))) { goto B21; }
if ((((namespace\__loadF64($l1 + 16)) != (0.0)))) { goto B21; }
if ((((namespace\__loadF64($l1 + 24)) != (0.0)))) { goto B21; }
if ((((namespace\__loadF64($l1 + 32)) != (0.0)))) { goto B21; }
if ((((namespace\__loadF64($l1 + 40)) != (0.0)))) { goto B21; }
if ((((namespace\__loadF64($l1 + 48)) != (0.0)))) { goto B21; }
if ((((namespace\__loadF64($l1 + 56)) != (0.0)))) { goto B21; }
if ((((namespace\__loadF64($l1 + 64)) != (0.0)))) { goto B21; }
if ((((namespace\__loadF64($l1 + 72)) != (0.0)))) { goto B21; }
if ((((namespace\__loadF64($l1 + 80)) != (0.0)))) { goto B21; }
if ((((namespace\__loadF64($l1 + 88)) != (0.0)))) { goto B21; }
$l4 = 0;
if (((((int)(((namespace\__loadI64($l0 + 136)) === 0))) === 0))) { goto B20; }
B21:
$t26 = F866::run(-3750763034362895579, $l3);
$t27 = namespace\__loadF64($l1 + 8);
$t28 = F866::run($t26, $t27);
$t29 = namespace\__loadF64($l1 + 16);
$t30 = F866::run($t28, $t29);
$t31 = namespace\__loadF64($l1 + 24);
$t32 = F866::run($t30, $t31);
$t33 = namespace\__loadF64($l1 + 32);
$t34 = F866::run($t32, $t33);
$t35 = namespace\__loadF64($l1 + 40);
$t36 = F866::run($t34, $t35);
$t37 = namespace\__loadF64($l1 + 48);
$t38 = F866::run($t36, $t37);
$t39 = namespace\__loadF64($l1 + 56);
$t40 = F866::run($t38, $t39);
$t41 = namespace\__loadF64($l1 + 64);
$t42 = F866::run($t40, $t41);
$t43 = namespace\__loadF64($l1 + 72);
$t44 = F866::run($t42, $t43);
$t45 = namespace\__loadF64($l1 + 80);
$t46 = F866::run($t44, $t45);
$t47 = namespace\__loadF64($l1 + 88);
$l5 = (F866::run($t46, $t47));
$l6 = ((((($l5 >> 32) & 4294967295)) ^ $l5) & 0xFFFFFFFF);
F597::run($l2, $l0, $l6);
$l7 = ($l0 + 176) & 0xFFFFFFFF;
$l8 = ($l0 + 128) & 0xFFFFFFFF;
$l9 = ($l1 + 64) & 0xFFFFFFFF;
$l10 = ($l1 + 32) & 0xFFFFFFFF;
$l11 = (namespace\__loadI32($l0 + 176));
$l12 = (namespace\__loadI64($l0 + 184));
$l13 = (namespace\__loadI32($l0 + 128));
$l14 = (namespace\__loadI64($l0 + 136));
$l5 = (namespace\__loadI64($l2));
$l15 = ((($l5 & 255) === 0)) ? 4294967295 : ((((($l5 >> 32) & 4294967295)) & 0xFFFFFFFF));
$l4 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 4294967295))) { goto B106; }
$l5 = $l4;
if ((!(($l5 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B19; }
$l16 = ($l13 + ((($l4 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((F1769::run($l16, $l1)) & 1) === 0))) { goto B114; }
if (((((F1769::run(($l16 + 32) & 0xFFFFFFFF, $l10)) & 1) === 0))) { goto B114; }
if (((F1769::run(($l16 + 64) & 0xFFFFFFFF, $l9)) & 1)) { goto B20; }
B114:
if ((!(($l5 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B18; }
$l4 = (namespace\__loadI32((($l11 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
continue 1;
}
B106:
$t64 = F247::run($l8, 96, 3566404515);
namespace\__copy($__bloodpdfEngineM, $t64, $l1, 96);
namespace\__storeI32((namespace\f69($l7, 4, 3566404515)), $l15);
$l4 = ($l14 & 0xFFFFFFFF);
F264::run($l0, $l6, $l4);
B20:
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
$s0 = $l4;
return $s0;
B19:
namespace\f48(1783202257, 109);
namespace\__trap();
B18:
namespace\f48(1783202257, 120);
namespace\__trap();
}
}
