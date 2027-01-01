<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F614 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l3 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = F403::run($l0);
$l4 = (namespace\f414($l0));
if ((((namespace\__loadI64($l0 + 3032)) === 0))) { goto B21; }
$t4 = namespace\__loadI64($l0 + 2648);
$l5 = (namespace\__loadI32($l0 + 3208));
if ((!(($l5 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B19; }
$l5 = ((namespace\__loadI32($l0 + 2640)) + ((($l5 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t8 = namespace\__loadF64($l5 + 888);
$t9 = namespace\__loadF64($l5 + 896);
$t10 = namespace\__loadI64($l5 + 744);
F785::run(($l3 + 112) & 0xFFFFFFFF, $l0, $l1, $t8, $t9, $t10);
$l6 = 0.0;
$t11 = namespace\__loadF64($l3 + 112);
$t12 = namespace\__loadF64($l5 + 888);
$l7 = $t11 - $t12;
if (((((int)(($l7 >= (0.0)))) === 0))) { goto B20; }
$l6 = $l7;
if ((($l7 != (0.0)))) { goto B20; }
B21:
$l6 = 0.0;
B20:
$l7 = (namespace\__loadF64($l1 + 24));
if (((((int)((($l6 + $l7) > ($l4 + (0.02))))) === 0))) { goto B48; }
if (((namespace\__loadI328U($l0 + 3254)) & 1)) { goto B48; }
F417::run($l0);
B48:
$l4 = (namespace\f414($l0));
$l6 = (namespace\__loadF64($l1 + 8));
if (((namespace\__loadI328U($l0 + 3256)))) { goto B62; }
$t23 = namespace\f414($l0);
if (((((int)(($l7 <= ($t23 + (0.5))))) === 0))) { goto B62; }
$l5 = ($l0 + 1304) & 0xFFFFFFFF;
if (((((F608::run($l1, $l5)) & 1) === 0))) { goto B62; }
$t27 = F609::run($l1, $l5, 0);
$l7 = $l4 + $l6;
if (((((int)(($t27 > ($l7 + (0.5))))) === 0))) { goto B62; }
namespace\__zero24($l3 + 88);
F677::run($l1, $l7, $l5, ($l3 + 88) & 0xFFFFFFFF, 0);
$l8 = ($l0 + 2712) & 0xFFFFFFFF;
$l9 = (namespace\__loadI64($l3 + 104));
$l10 = (namespace\__loadI64($l3 + 96));
$l11 = $l10;
$l12 = (namespace\__loadI32($l3 + 88));
$l13 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B90; }
$l6 = (namespace\__loadF64((($l13 + 8) & 0xFFFFFFFF)));
$l4 = (namespace\__loadF64($l13));
namespace\__copy($__bloodpdfEngineM, $l3, ($l13 + 16) & 0xFFFFFFFF, 88);
$l5 = (F803::run($l8, 128, 3802157223));
namespace\__storeF64($l5 + 16, $l6);
namespace\__storeF64($l5 + 8, $l4);
namespace\__storeI328($l5, 1);
namespace\__copy($__bloodpdfEngineM, ($l5 + 24) & 0xFFFFFFFF, $l3, 88);
namespace\__storeF64($l5 + 120, $l6 - $l7);
namespace\__storeF64($l5 + 112, $l2);
$t36 = namespace\__loadI64($l0 + 2720);
namespace\__storeI64($l0 + 2720, (\is_int($v64 = $t36 + 1) ? $v64 : namespace\__add64($t36, 1)));
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l13 = ($l13 + 104) & 0xFFFFFFFF;
continue 1;
}
B90:
$l11 = (namespace\__loadI64(0 + 1298456));
$l14 = $l11 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l14 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1)))) | ($l11 & -4294967296));
namespace\f153($l12, ($l12) ? ((($l9 === 0)) ? $l10 : 0) : $l10, $l9);
namespace\__storeI6432(0 + 1298456, $l11);
$l6 = (namespace\__loadF64($l1 + 8));
B62:
$l5 = (namespace\__loadI32($l0 + 3208));
$t40 = F555::run($l0);
$t41 = F408::run($l0);
$t42 = namespace\__loadF64($l0 + 3144);
F556::run($l1, $l2 + $t40, ($t41 + $t42) - $l6, ($l0 + 1896) & 0xFFFFFFFF, ($l0 + 2616) & 0xFFFFFFFF);
F557::run($l0, $l1, $l5);
$l6 = (namespace\__loadF64($l1 + 24));
F558::run($l0, $l5, $l1);
$t44 = namespace\__loadF64($l0 + 3144);
namespace\__storeF64($l0 + 3144, $l6 + $t44);
if ((($l6 > (0.0)))) { goto B137; }
$t46 = namespace\__loadI64($l0 + 2648);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t46 ^ \PHP_INT_MIN)))) { goto B18; }
if ((((namespace\__loadI64((((((namespace\__loadI32($l0 + 2640)) + ((($l5 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF))) === 0))) { goto B136; }
B137:
namespace\__storeI328($l0 + 3254, 0);
B136:
$__bloodpdfEngineG0 = ($l3 + 144) & 0xFFFFFFFF;
return;
B19:
namespace\f48(1901078611, 15);
namespace\__trap();
B18:
namespace\f48(1901078611, 176);
namespace\__trap();
}
}
