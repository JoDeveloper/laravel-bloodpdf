<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2230 {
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
$l20 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l6 = (int)(($l5 < -6917529027641081856));
$l7 = ($l6) ? (((($l5 >> 56) & 255)) & 31) : $t1;
namespace\f93(($l4 + 120) & 0xFFFFFFFF, (\is_int($v64 = $l7 + 16) ? $v64 : namespace\__add64($l7, 16)));
$t2 = namespace\__loadI32($l1);
$l8 = ($l6) ? $l1 : $t2;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B30; }
$l10 = ($l8 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l6 = (namespace\__loadI328U($l10));
if ((((((($l6 & 223) + 4294967231) & 0xFFFFFFFF) & 255) < 26))) { goto B34; }
if ((($l6 !== 95))) { goto B33; }
B34:
$l6 = $l10;
$l5 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 !== $l5))) { goto B47; }
$l5 = $l7;
goto B29;
B47:
$l11 = (namespace\__loadI328U($l6));
if (((F1840::run($l11)) & 1)) { goto B53; }
if ((($l11 === 95))) { goto B53; }
if ((($l11 !== 45))) { goto B29; }
B53:
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
}
B33:
namespace\f95(($l4 + 120) & 0xFFFFFFFF, $l6);
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
continue 1;
B30:
$l10 = (namespace\__loadI32($l4 + 120));
$l5 = (namespace\__loadI64($l4 + 128));
F706::run(($l4 + 48) & 0xFFFFFFFF, (($l5 === 0)) ? 1299584 : $l10, $l5);
$l5 = (namespace\__loadI64($l4 + 64));
$l7 = (namespace\__loadI64($l4 + 56));
$l6 = (namespace\__loadI32($l4 + 52));
$l11 = (namespace\__loadI32($l4 + 48));
if ((((namespace\__loadI64($l4 + 136)) === 0))) { goto B86; }
namespace\f80($l10);
B86:
namespace\__storeI32($l0, $l11);
namespace\__storeI32($l0 + 4, $l6);
namespace\__storeI64($l0 + 8, $l7);
namespace\__storeI64($l0 + 16, $l5);
$__bloodpdfEngineG0 = ($l4 + 144) & 0xFFFFFFFF;
return;
B29:
namespace\f67(($l4 + 24) & 0xFFFFFFFF, $l1, $l9, $l5);
$l12 = (namespace\__loadI64($l4 + 40));
namespace\__storeI64($l4 + 112, $l12);
$l13 = (namespace\__loadI64($l4 + 32));
namespace\__storeI64($l4 + 104, $l13);
namespace\__storeI32($l4 + 100, (namespace\__loadI32($l4 + 28)));
$l14 = (namespace\__loadI32($l4 + 24));
namespace\__storeI32($l4 + 96, $l14);
$l11 = 1;
$l6 = 1;
if ((($l9 === 0))) { goto B113; }
$l6 = (namespace\__loadI328U((($l10 + 4294967295) & 0xFFFFFFFF)));
$l6 = ((int)((((($l6 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) & ((int)((($l6 & 255) !== 46)));
B113:
if ((!(($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B120; }
$l11 = (int)(((namespace\__loadI328U((($l8 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 40));
B120:
if (($l6 & $l11)) { goto B127; }
$l15 = ((($l12 >> 56) & 255)) & 31;
goto B126;
B127:
$l6 = (int)(($l12 < -6917529027641081856));
$l16 = ($l6) ? (($l4 + 96) & 0xFFFFFFFF) : $l14;
$l15 = ((($l12 >> 56) & 255)) & 31;
$l17 = ($l6) ? $l15 : $l13;
if ((($l17 !== 4))) { goto B136; }
if (((namespace\f21($l16, 1058549, 4)))) { goto B136; }
namespace\f94(($l4 + 120) & 0xFFFFFFFF, 1089388, 1);
goto B135;
B136:
$l18 = ($l17 & 0xFFFFFFFF);
$l11 = 0;
$l9 = 4;
$l6 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B126; }
$l19 = (namespace\__loadI64((($l6 + 16) & 0xFFFFFFFF)));
$t35 = namespace\__loadI64((($l6 + 8) & 0xFFFFFFFF));
$l10 = (int)(($l19 < -6917529027641081856));
if ((($l17 !== (($l10) ? (((($l19 >> 56) & 255)) & 31) : $t35)))) { goto B156; }
if ((($l17 === 0))) { goto B155; }
$t38 = namespace\__loadI32($l6);
if ((((namespace\f21($l16, ($l10) ? $l6 : $t38, $l18)) === 0))) { goto B155; }
B156:
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l6 = ($l6 + 24) & 0xFFFFFFFF;
$l11 = ($l11 + 1) & 0xFFFFFFFF;
continue 1;
B155:
break;
}
$l20 = (namespace\__loadF64((($l3 + (($l11 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((((\abs($l20)) < (1.0E-5)))) { goto B177; }
F2191::run($l4, $l20);
$l9 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l4 + 88, $l9);
$l19 = (namespace\__loadI64($l4 + 8));
namespace\__storeI64($l4 + 80, $l19);
namespace\__storeI32($l4 + 76, (namespace\__loadI32($l4 + 4)));
$l6 = (namespace\__loadI32($l4));
namespace\__storeI32($l4 + 72, $l6);
$l11 = (int)(($l9 < -6917529027641081856));
namespace\f94(($l4 + 120) & 0xFFFFFFFF, ($l11) ? (($l4 + 72) & 0xFFFFFFFF) : $l6, ($l11) ? (((($l9 >> 56) & 255)) & 31) : $l19);
if ((((namespace\__loadI64($l4 + 88)) < 1))) { goto B135; }
namespace\f64(($l4 + 72) & 0xFFFFFFFF);
goto B135;
B177:
namespace\f94(($l4 + 120) & 0xFFFFFFFF, 1089388, 1);
B135:
$l9 = $l5;
if ((((namespace\__loadI64($l4 + 112)) < 1))) { continue 1; }
namespace\f64(($l4 + 96) & 0xFFFFFFFF);
$l9 = $l5;
continue 1;
B126:
$l6 = (int)(($l12 < -6917529027641081856));
namespace\f94(($l4 + 120) & 0xFFFFFFFF, ($l6) ? (($l4 + 96) & 0xFFFFFFFF) : $l14, ($l6) ? $l15 : $l13);
$l9 = $l5;
if ((((namespace\__loadI64($l4 + 112)) < 1))) { continue 1; }
namespace\f64(($l4 + 96) & 0xFFFFFFFF);
$l9 = $l5;
continue 1;
}
}
}
