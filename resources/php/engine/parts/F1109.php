<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1109 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l4 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (namespace\__loadF64($l3 + 24));
$l6 = (namespace\__loadF64($l3 + 16));
$l7 = (namespace\__loadF64($l3 + 8));
$l8 = (namespace\__loadF64($l3));
namespace\f65(($l4 + 72) & 0xFFFFFFFF, $l1);
$l9 = (namespace\__loadI64($l4 + 88));
namespace\__storeI64($l4 + 184, $l9);
namespace\__storeI64($l4 + 176, (namespace\__loadI64($l4 + 80)));
namespace\__storeI64($l4 + 168, (namespace\__loadI64($l4 + 72)));
F887::run(($l4 + 48) & 0xFFFFFFFF, ($l4 + 168) & 0xFFFFFFFF);
$l10 = (namespace\__loadI64($l4 + 64));
namespace\__storeI64($l4 + 160, $l10);
$l11 = (namespace\__loadI64($l4 + 56));
namespace\__storeI64($l4 + 152, $l11);
namespace\__storeI32($l4 + 148, (namespace\__loadI32($l4 + 52)));
$l1 = (namespace\__loadI32($l4 + 48));
namespace\__storeI32($l4 + 144, $l1);
$l3 = 0;
$l11 = namespace\__add64(((($l10 < -6917529027641081856)) ? (((($l10 >> 56) & 255)) & 31) : $l11), -1);
if ((((3 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B51; }
$t12 = ($l11 & 0xFFFFFFFF);
if ($t12 === 0) { goto B55; } elseif ($t12 === 1) { goto B51; } elseif ($t12 === 2) { goto B51; } elseif ($t12 === 3) { goto B56; } else { goto B55; }
B56:
if ((((namespace\__loadI32(((($l10 < -6917529027641081856)) ? (($l4 + 144) & 0xFFFFFFFF) : $l1))) !== 1701736302))) { goto B51; }
if ((($l10 < 1))) { goto B50; }
namespace\f64(($l4 + 144) & 0xFFFFFFFF);
goto B50;
B55:
$l3 = (int)(((namespace\__loadI328U(((($l10 < -6917529027641081856)) ? (($l4 + 144) & 0xFFFFFFFF) : $l1))) === 48));
B51:
if ((($l10 < 1))) { goto B71; }
namespace\f64(($l4 + 144) & 0xFFFFFFFF);
B71:
if ((($l3 === 0))) { goto B49; }
B50:
if ((($l9 < 1))) { goto B79; }
namespace\f64(($l4 + 168) & 0xFFFFFFFF);
B79:
namespace\__storeI64($l0 + 7, 0);
namespace\__storeI64($l0, 0);
goto B48;
B49:
namespace\f934(($l4 + 120) & 0xFFFFFFFF, ($l4 + 168) & 0xFFFFFFFF);
if ((($l9 < 1))) { goto B89; }
namespace\f64(($l4 + 168) & 0xFFFFFFFF);
B89:
$l12 = 0.75;
$l13 = 0;
$l10 = 0;
$l14 = (namespace\__loadI64($l4 + 136));
$l15 = (namespace\__loadI64($l4 + 128));
$l16 = (namespace\__loadI32($l4 + 120));
$l17 = 0;
$l18 = $l2;
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = ($l16 + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === $l10))) { goto B116; }
F887::run(($l4 + 24) & 0xFFFFFFFF, $l3);
$l9 = (namespace\__loadI64($l4 + 40));
namespace\__storeI64($l4 + 112, $l9);
$l11 = (namespace\__loadI64($l4 + 32));
namespace\__storeI64($l4 + 104, $l11);
namespace\__storeI32($l4 + 100, (namespace\__loadI32($l4 + 28)));
$l20 = (namespace\__loadI32($l4 + 24));
namespace\__storeI32($l4 + 96, $l20);
$l21 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l1 = (F1107::run(($l4 + 96) & 0xFFFFFFFF)) & 255;
if ((($l1 === 10))) { goto B132; }
$l10 = $l21;
$l13 = $l1;
if ((($l9 < 1))) { continue 2; }
namespace\f64(($l4 + 96) & 0xFFFFFFFF);
$l10 = $l21;
$l13 = $l1;
continue 2;
B132:
F2090::run(($l4 + 8) & 0xFFFFFFFF, $l3, $l8, $l7, $l6, $l5);
if ((((namespace\__loadI64($l4 + 8)) === 1))) { goto B115; }
$l1 = 0;
$l22 = (int)(($l9 < -6917529027641081856));
if ((((($l22) ? (((($l9 >> 56) & 255)) & 31) : $l11) === 12))) { goto B114; }
goto B113;
B116:
namespace\f325($l16, $l15, $l14);
namespace\__storeI328($l0 + 12, $l13);
namespace\__storeI328($l0 + 14, $l17 & 1);
namespace\__storeI328($l0 + 13, 1);
namespace\__storeI32($l0 + 8, $l18);
namespace\__storeF64($l0, ($l19 & 1) ? $l12 : (2.25));
goto B48;
B115:
$t35 = namespace\__loadI64($l4 + 16);
$l12 = \unpack('e', \pack('q', $t35))[1];
$l19 = 1;
$l10 = $l21;
if ((($l9 < 1))) { continue 2; }
namespace\f64(($l4 + 96) & 0xFFFFFFFF);
$l10 = $l21;
continue 2;
B114:
$l1 = (int)(((namespace\f21(($l22) ? (($l4 + 96) & 0xFFFFFFFF) : $l20, 1053565, 12)) === 0));
B113:
if ((($l9 < 1))) { goto B177; }
namespace\f64(($l4 + 96) & 0xFFFFFFFF);
B177:
if (($l1)) { goto B110; }
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l9 = (F1101::run($l3, $l2));
$l3 = ($l3 + 24) & 0xFFFFFFFF;
if (((($l9 & 255) !== 1))) { continue 1; }
break;
}
$l18 = (((($l9 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
goto B109;
B110:
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l18 = $l2;
B109:
$l17 = $l1 ^ 1;
continue 1;
}
B48:
$__bloodpdfEngineG0 = ($l4 + 192) & 0xFFFFFFFF;
}
}
