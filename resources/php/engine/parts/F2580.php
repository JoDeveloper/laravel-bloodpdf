<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2580 {
public static function run($l0, $l1, $l2) {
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
$l3 = ($__bloodpdfEngineG0 - 288) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\__zero24($l3 + 264);
$t0 = namespace\__loadI64($l1 + 152);
if ((!(($l2 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B20; }
$l4 = ((namespace\__loadI32($l1 + 144)) + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l4 + 26)) === 1))) { goto B24; }
namespace\__zero24($l0);
goto B16;
B24:
$l5 = (namespace\__loadI32($l4 + 12));
$t6 = namespace\__loadI32($l4 + 16);
$l6 = ($l5 + $t6) & 0xFFFFFFFF;
if ((($l6 < $l5))) { goto B19; }
$l4 = ($l3 + 104) & 0xFFFFFFFF;
$l7 = ((($l5 > $l6)) ? $l5 : $l6);
$l8 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === $l8))) { goto B44; }
F2187::run(($l3 + 56) & 0xFFFFFFFF, $l1, $l8);
$l9 = (namespace\__loadI64($l3 + 72));
namespace\__storeI64($l3 + 192, $l9);
namespace\__storeI64($l3 + 184, (namespace\__loadI64($l3 + 64)));
namespace\__storeI64($l3 + 176, (namespace\__loadI64($l3 + 56)));
F1910::run(($l3 + 32) & 0xFFFFFFFF, ($l3 + 176) & 0xFFFFFFFF);
$l10 = (namespace\__loadI64($l3 + 48));
$l11 = (namespace\__loadI64($l3 + 40));
$l5 = (namespace\__loadI32($l3 + 32));
if ((($l9 < 1))) { goto B64; }
namespace\f64(($l3 + 176) & 0xFFFFFFFF);
B64:
namespace\__storeI32($l3 + 244, 0);
namespace\__storeI32($l3 + 240, $l5);
namespace\__storeI64($l3 + 256, $l10);
namespace\__storeI64($l3 + 248, $l11);
$l6 = (int)(($l10 < -6917529027641081856));
if ((((($l6) ? (((($l10 >> 56) & 255)) & 31) : $l11) !== 9))) { goto B76; }
if ((((namespace\f21(($l6) ? (($l3 + 240) & 0xFFFFFFFF) : $l5, 1058395, 9)) === 0))) { goto B75; }
B76:
namespace\__store24($l3 + 152, 0, 411, 1074782);
if (((((namespace\f341(($l3 + 152) & 0xFFFFFFFF, ($l3 + 240) & 0xFFFFFFFF)) & 1) === 0))) { goto B74; }
B75:
F2082::run(($l3 + 8) & 0xFFFFFFFF, $l1, $l8);
$l10 = (namespace\__loadI64($l3 + 8));
$l11 = (namespace\__loadI64($l3 + 16));
$l9 = (namespace\__loadI64($l3 + 24));
$l5 = (namespace\f69(($l3 + 264) & 0xFFFFFFFF, 48, 705636021));
namespace\__storeI64($l5 + 40, $l9);
namespace\__storeI64($l5 + 32, $l11);
namespace\__storeI64($l5 + 24, $l10);
namespace\__storeI64($l5 + 16, (namespace\__loadI64($l3 + 256)));
namespace\__storeI64($l5 + 8, (namespace\__loadI64($l3 + 248)));
namespace\__storeI64($l5, (namespace\__loadI64($l3 + 240)));
goto B73;
B74:
if ((($l10 < 1))) { goto B73; }
namespace\f64(($l3 + 240) & 0xFFFFFFFF);
B73:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B44:
F1917::run(($l3 + 208) & 0xFFFFFFFF, $l1, $l2, 1248536);
if (((namespace\__loadI328U($l3 + 208)))) { goto B18; }
goto B17;
B20:
namespace\f48(352818010, 3);
namespace\__trap();
B19:
namespace\f45(352818010, 22);
namespace\__trap();
B18:
$l8 = (namespace\__loadI64($l3 + 232));
$l5 = ($l3 + 216) & 0xFFFFFFFF;
F1025::run(($l3 + 128) & 0xFFFFFFFF, $l5);
if ((($l8 < 1))) { goto B136; }
namespace\f64($l5);
B136:
namespace\__storeI3216($l3 + 206, 256);
$l7 = (namespace\__loadI64($l3 + 144));
$l9 = (namespace\__loadI64($l3 + 136));
$l6 = (namespace\__loadI32($l3 + 128));
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 2))) { goto B152; }
$l1 = (namespace\__loadI328U((((($l3 + 206) & 0xFFFFFFFF) + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF))) & 255;
$l8 = $l9;
$l5 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B151; }
if ((((namespace\__loadI328U((($l5 + 48) & 0xFFFFFFFF))) !== $l1))) { goto B163; }
$l10 = (namespace\__loadI64($l5 + 16));
namespace\__storeI64($l3 + 96, $l10);
namespace\__storeI64($l3 + 88, (namespace\__loadI64($l5 + 8)));
namespace\__storeI64($l3 + 80, (namespace\__loadI64($l5)));
if ((($l10 > 0))) { goto B175; }
if ((($l10 !== -5764607523034234880))) { goto B174; }
B175:
namespace\f115(($l3 + 80) & 0xFFFFFFFF);
B174:
namespace\__storeI64($l4 + 16, (namespace\__loadI64((($l5 + 40) & 0xFFFFFFFF))));
namespace\__storeI64($l4 + 8, (namespace\__loadI64((($l5 + 32) & 0xFFFFFFFF))));
namespace\__storeI64($l4, (namespace\__loadI64((($l5 + 24) & 0xFFFFFFFF))));
$l10 = (namespace\__loadI64($l3 + 120));
if ((($l10 > 0))) { goto B190; }
if ((($l10 !== -5764607523034234880))) { goto B189; }
B190:
namespace\f115($l4);
B189:
$t52 = namespace\f69(($l3 + 264) & 0xFFFFFFFF, 48, 705636021);
namespace\__copy($__bloodpdfEngineM, $t52, ($l3 + 80) & 0xFFFFFFFF, 48);
B163:
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l5 = ($l5 + 56) & 0xFFFFFFFF;
continue 1;
}
B152:
F244::run($l6, $l9, $l7);
goto B17;
B151:
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
continue 1;
}
B17:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l3 + 280)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l3 + 272)));
namespace\__storeI64($l0, (namespace\__loadI64($l3 + 264)));
B16:
$__bloodpdfEngineG0 = ($l3 + 288) & 0xFFFFFFFF;
}
}
