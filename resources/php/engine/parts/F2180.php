<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2180 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l6 = (int)(($l5 < -6917529027641081856));
$l7 = ($l6) ? (((($l5 >> 56) & 255)) & 31) : $t1;
namespace\f97(($l4 + 120) & 0xFFFFFFFF, (\is_int($v64 = $l7 + 16) ? $v64 : namespace\__add64($l7, 16)));
$t2 = namespace\__loadI32($l1);
$l8 = ($l6) ? $l1 : $t2;
$l9 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l10 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B32; }
$l11 = ($l10 & 0xFFFFFFFF);
$l6 = ($l8 + $l11) & 0xFFFFFFFF;
$l12 = (namespace\__loadI328U($l6));
if ((((((($l12 & 223) + 4294967231) & 0xFFFFFFFF) & 255) < 26))) { goto B36; }
if ((($l12 !== 95))) { goto B35; }
B36:
$l5 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 !== $l5))) { goto B49; }
$l5 = $l7;
goto B31;
B49:
$l12 = (namespace\__loadI328U($l6));
if (((F1825::run($l12)) & 1)) { goto B55; }
if ((($l12 === 95))) { goto B55; }
if ((($l12 !== 45))) { goto B31; }
B55:
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
}
B35:
namespace\f99(($l4 + 120) & 0xFFFFFFFF, $l12);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
continue 1;
B32:
$l11 = (namespace\__loadI32($l4 + 120));
$l5 = (namespace\__loadI64($l4 + 128));
F639::run(($l4 + 48) & 0xFFFFFFFF, (($l5 === 0)) ? 1298688 : $l11, $l5);
$l5 = (namespace\__loadI64($l4 + 64));
$l7 = (namespace\__loadI64($l4 + 56));
$l6 = (namespace\__loadI32($l4 + 52));
$l12 = (namespace\__loadI32($l4 + 48));
if ((((namespace\__loadI64($l4 + 136)) === 0))) { goto B88; }
namespace\f85($l11);
B88:
namespace\__storeI32($l0, $l12);
namespace\__storeI32($l0 + 4, $l6);
namespace\__storeI64($l0 + 8, $l7);
namespace\__storeI64($l0 + 16, $l5);
$__bloodpdfEngineG0 = ($l4 + 144) & 0xFFFFFFFF;
return;
B31:
namespace\f67(($l4 + 24) & 0xFFFFFFFF, $l1, $l10, $l5);
$l13 = (namespace\__loadI64($l4 + 40));
namespace\__storeI64($l4 + 112, $l13);
$l14 = (namespace\__loadI64($l4 + 32));
namespace\__storeI64($l4 + 104, $l14);
namespace\__storeI32($l4 + 100, (namespace\__loadI32($l4 + 28)));
$l15 = (namespace\__loadI32($l4 + 24));
namespace\__storeI32($l4 + 96, $l15);
if ((($l10 === 0))) { goto B117; }
$l6 = (namespace\__loadI328U((($l9 + $l11) & 0xFFFFFFFF)));
$l6 = ((int)((((($l6 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) & ((int)(($l6 !== 46)));
if (((($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B116; }
if ((($l6 === 0))) { goto B115; }
goto B114;
B117:
$l6 = 1;
if ((!(($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B114; }
B116:
if ((($l6 === 0))) { goto B115; }
if (((((namespace\__loadI328U((($l8 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF))) & 255) !== 40))) { goto B114; }
B115:
$l16 = ((($l13 >> 56) & 255)) & 31;
goto B113;
B114:
$l6 = (int)(($l13 < -6917529027641081856));
$l17 = ($l6) ? (($l4 + 96) & 0xFFFFFFFF) : $l15;
$l16 = ((($l13 >> 56) & 255)) & 31;
$l18 = ($l6) ? $l16 : $l14;
if ((($l18 !== 4))) { goto B145; }
if ((((namespace\__loadI32($l17)) !== 1701736302))) { goto B145; }
namespace\f98(($l4 + 120) & 0xFFFFFFFF, 1088553, 1);
goto B144;
B145:
$l19 = ($l18 & 0xFFFFFFFF);
$l12 = 0;
$l10 = 4;
$l6 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B113; }
$l20 = (namespace\__loadI64((($l6 + 16) & 0xFFFFFFFF)));
$t38 = namespace\__loadI64((($l6 + 8) & 0xFFFFFFFF));
$l11 = (int)(($l20 < -6917529027641081856));
if ((($l18 !== (($l11) ? (((($l20 >> 56) & 255)) & 31) : $t38)))) { goto B165; }
if ((($l18 === 0))) { goto B164; }
$t41 = namespace\__loadI32($l6);
if ((((namespace\f21($l17, ($l11) ? $l6 : $t41, $l19)) === 0))) { goto B164; }
B165:
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l6 = ($l6 + 24) & 0xFFFFFFFF;
$l12 = ($l12 + 1) & 0xFFFFFFFF;
continue 1;
B164:
break;
}
$l21 = (namespace\__loadF64((($l3 + (($l12 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((((\abs($l21)) < (1.0E-5)))) { goto B186; }
F2142::run($l4, $l21);
$l10 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l4 + 88, $l10);
$l20 = (namespace\__loadI64($l4 + 8));
namespace\__storeI64($l4 + 80, $l20);
namespace\__storeI32($l4 + 76, (namespace\__loadI32($l4 + 4)));
$l6 = (namespace\__loadI32($l4));
namespace\__storeI32($l4 + 72, $l6);
$l12 = (int)(($l10 < -6917529027641081856));
namespace\f98(($l4 + 120) & 0xFFFFFFFF, ($l12) ? (($l4 + 72) & 0xFFFFFFFF) : $l6, ($l12) ? (((($l10 >> 56) & 255)) & 31) : $l20);
if ((((namespace\__loadI64($l4 + 88)) < 1))) { goto B144; }
namespace\f64(($l4 + 72) & 0xFFFFFFFF);
goto B144;
B186:
namespace\f98(($l4 + 120) & 0xFFFFFFFF, 1088553, 1);
B144:
$l10 = $l5;
if ((((namespace\__loadI64($l4 + 112)) < 1))) { continue 1; }
namespace\f64(($l4 + 96) & 0xFFFFFFFF);
$l10 = $l5;
continue 1;
B113:
$l6 = (int)(($l13 < -6917529027641081856));
namespace\f98(($l4 + 120) & 0xFFFFFFFF, ($l6) ? (($l4 + 96) & 0xFFFFFFFF) : $l15, ($l6) ? $l16 : $l14);
$l10 = $l5;
if ((((namespace\__loadI64($l4 + 112)) < 1))) { continue 1; }
namespace\f64(($l4 + 96) & 0xFFFFFFFF);
$l10 = $l5;
continue 1;
}
}
}
