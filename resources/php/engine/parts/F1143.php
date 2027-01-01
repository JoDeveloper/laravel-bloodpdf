<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1143 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l3 = ($__bloodpdfEngineG0 - 3392) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (namespace\__loadI64($l1 + 2560));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B23; }
$l5 = (namespace\__loadI32($l1 + 2552));
$l6 = ($l2 & 0xFFFFFFFF);
$l7 = ($l5 + ((($l6 * 584) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l7 + 573)) !== 1))) { goto B23; }
if (((namespace\__loadI328U($l7)))) { goto B23; }
$l8 = (namespace\__loadI64($l7 + 88));
if ((($l8 === 0))) { goto B23; }
$l9 = (namespace\__loadI64($l7 + 136));
if ((($l9 === 0))) { goto B23; }
$l10 = 0;
if ((((namespace\__loadI64($l1 + 2568)) !== 0))) { goto B47; }
namespace\__store24($l3 + 3368, 0, $l4, $l5);
F957::run(($l3 + 3368) & 0xFFFFFFFF, $l4, $l4, 1336536979);
$l5 = (namespace\__loadI32($l3 + 3368));
$l4 = (namespace\__loadI64($l3 + 3376));
$l11 = (namespace\__loadI64($l3 + 3384));
namespace\__store24($l1 + 2552, $l11, $l4, $l5);
$l10 = (int)(($l11 === 0));
B47:
$l12 = ($l5 + ((($l6 * 584) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l7 = ($l12 + 80) & 0xFFFFFFFF;
$l11 = (namespace\__loadI64($l7));
namespace\__storeI64($l7, 0);
$l7 = ($l12 + 88) & 0xFFFFFFFF;
$l13 = (namespace\__loadI64($l7));
namespace\__storeI64($l7, 0);
$l7 = ($l12 + 96) & 0xFFFFFFFF;
$l14 = (namespace\__loadI64($l7));
namespace\__storeI64($l7, 0);
namespace\__storeI64($l3 + 3360, $l14);
namespace\__storeI64($l3 + 3352, $l13);
namespace\__storeI64($l3 + 3344, $l11);
if ((!(($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B22; }
$l11 = (namespace\__loadI64($l0 + 264));
$l7 = (namespace\__loadI32((($l12 + 560) & 0xFFFFFFFF)));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B87; }
$l7 = ((namespace\__loadI32($l0 + 256)) + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
goto B86;
B87:
if ((($l11 === 0))) { goto B21; }
$l7 = (namespace\__loadI32($l0 + 256));
B86:
namespace\__copy($__bloodpdfEngineM, ($l3 + 216) & 0xFFFFFFFF, $l7, 3128);
F136::run(($l3 + 216) & 0xFFFFFFFF);
$l15 = (namespace\__loadI32((($l12 + 564) & 0xFFFFFFFF)));
namespace\f75(($l3 + 24) & 0xFFFFFFFF, 0, 0, 0, 40, 1336536979);
$l11 = (namespace\__loadI64($l3 + 32));
$l7 = (namespace\__loadI32($l3 + 24));
namespace\__storeI64($l7 + 16, (namespace\__loadI64($l3 + 3360)));
namespace\__storeI64($l7 + 8, (namespace\__loadI64($l3 + 3352)));
namespace\__storeI64($l7, (namespace\__loadI64($l3 + 3344)));
namespace\__storeI3216($l7 + 36, 8);
namespace\__storeI32($l7 + 32, $l15);
namespace\__storeI6432($l7 + 25, 0);
namespace\__storeI328($l7 + 24, 0);
namespace\__storeI648((($l7 + 31) & 0xFFFFFFFF), 0);
namespace\__storeI6416((($l7 + 29) & 0xFFFFFFFF), 0);
$t32 = namespace\__loadI32((($l12 + 272) & 0xFFFFFFFF));
$l13 = (namespace\__loadI64((($l12 + 280) & 0xFFFFFFFF)));
$t34 = namespace\__loadI32((($l12 + 296) & 0xFFFFFFFF));
$l14 = (namespace\__loadI64((($l12 + 304) & 0xFFFFFFFF)));
$t36 = namespace\__loadI328U((($l12 + 577) & 0xFFFFFFFF));
F942::run(($l3 + 144) & 0xFFFFFFFF, $l0, $l7, 1, (($l13 === 0)) ? 1299072 : $t32, $l13, (($l14 === 0)) ? 1299072 : $t34, $l14, ($l3 + 216) & 0xFFFFFFFF, $l9, $l8, $t36);
namespace\f860(($l3 + 216) & 0xFFFFFFFF);
$l13 = (namespace\__loadI64($l7));
namespace\__storeI64($l7, 0);
$l14 = (namespace\__loadI64($l7 + 8));
namespace\__storeI64($l7 + 8, 0);
$l16 = (namespace\__loadI64($l7 + 16));
namespace\__storeI64($l7 + 16, 0);
namespace\__storeI64($l3 + 136, $l16);
namespace\__storeI64($l3 + 128, $l14);
namespace\__storeI64($l3 + 120, $l13);
F952::run($l7, 1, $l11);
if ((($l10 === 0))) { goto B146; }
namespace\__store24($l3 + 3368, 0, $l4, $l5);
F957::run(($l3 + 3368) & 0xFFFFFFFF, $l4, $l4, 1336536979);
$l5 = (namespace\__loadI32($l3 + 3368));
$l4 = (namespace\__loadI64($l3 + 3376));
namespace\__store24($l1 + 2552, (namespace\__loadI64($l3 + 3384)), $l4, $l5);
B146:
$l7 = (($l6 * 584) & 0xFFFFFFFF);
$l0 = ($l5 + $l7) & 0xFFFFFFFF;
$l5 = ($l0 + 80) & 0xFFFFFFFF;
$t44 = namespace\__loadI32($l5);
$l12 = ($l0 + 88) & 0xFFFFFFFF;
$t45 = namespace\__loadI64($l12);
$l0 = ($l0 + 96) & 0xFFFFFFFF;
$t46 = namespace\__loadI64($l0);
F1154::run($t44, $t45, $t46);
namespace\__storeI64($l0, (namespace\__loadI64($l3 + 136)));
namespace\__storeI64($l12, (namespace\__loadI64($l3 + 128)));
namespace\__storeI64($l5, (namespace\__loadI64($l3 + 120)));
$l12 = (namespace\__loadI32($l1 + 2552));
$l5 = ($l12 + $l7) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l5 + 578)) !== 1))) { goto B179; }
$l11 = (namespace\__loadI64((($l5 + 352) & 0xFFFFFFFF)));
$l4 = ((($l11 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? $l11 : $l9;
$t54 = namespace\__loadI32($l5 + 344);
$l0 = (($l11 === 0)) ? 1299072 : $t54;
$l7 = (namespace\__loadI32($l3 + 144));
$l11 = (namespace\__loadI64($l3 + 152));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B179; }
if ((($l11 === 0))) { goto B20; }
F1155::run($l7, $l0, 0);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l7 = ($l7 + 24) & 0xFFFFFFFF;
$l0 = ($l0 + 16) & 0xFFFFFFFF;
continue 1;
}
B179:
$l13 = (namespace\__loadI64($l1 + 2560));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B19; }
if ((((namespace\__loadI328U($l5 + 579)) !== 1))) { goto B213; }
namespace\f20($l3, $l8, 0, $l9, 0);
if ((((namespace\__loadI64($l3 + 8)) !== 0))) { goto B17; }
$l4 = (namespace\__loadI64((($l5 + 376) & 0xFFFFFFFF)));
$l2 = ((($l4 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? $l4 : $l9;
$t66 = namespace\__loadI32($l5 + 368);
$l0 = (($l4 === 0)) ? 1299072 : $t66;
$t67 = namespace\__loadI32($l3 + 144);
$l4 = (namespace\__loadI64($l3));
$l7 = ($t67 + (namespace\__mul32((($l4 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l11 = (namespace\__loadI64($l3 + 152));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B213; }
if ((!(($l4 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B18; }
F1155::run($l7, $l0, 0);
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l7 = ($l7 + 24) & 0xFFFFFFFF;
$l0 = ($l0 + 16) & 0xFFFFFFFF;
continue 1;
}
B213:
namespace\__copy($__bloodpdfEngineM, ($l3 + 48) & 0xFFFFFFFF, ($l3 + 144) & 0xFFFFFFFF, 72);
if ((((namespace\__loadI64($l1 + 2568)) !== 0))) { goto B247; }
namespace\__store24($l3 + 3368, 0, $l13, $l12);
F957::run(($l3 + 3368) & 0xFFFFFFFF, $l13, $l13, 1336536979);
$l12 = (namespace\__loadI32($l3 + 3368));
$l2 = (namespace\__loadI64($l3 + 3376));
namespace\__store24($l1 + 2552, (namespace\__loadI64($l3 + 3384)), $l2, $l12);
B247:
$l1 = ($l12 + ((($l6 * 584) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l1)) !== 1))) { goto B266; }
F951::run($l1);
B266:
namespace\__storeI328($l1, 1);
namespace\__copy($__bloodpdfEngineM, ($l1 + 1) & 0xFFFFFFFF, ($l3 + 41) & 0xFFFFFFFF, 79);
B23:
$__bloodpdfEngineG0 = ($l3 + 3392) & 0xFFFFFFFF;
return;
B22:
namespace\f48(668268489, 61);
namespace\__trap();
B21:
namespace\f48(668268489, 83);
namespace\__trap();
B20:
namespace\f48(668268489, 163);
namespace\__trap();
B19:
namespace\f48(668268489, 170);
namespace\__trap();
B18:
namespace\f48(668268489, 195);
namespace\__trap();
B17:
namespace\f45(668268489, 188);
namespace\__trap();
}
}
