<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1384 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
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
$l14 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 1904) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F730::run(($l2 + 1624) & 0xFFFFFFFF, $l1);
$l3 = 0;
$l4 = 26;
$l5 = (namespace\__loadI64($l2 + 1776));
$l6 = 0;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === $l7))) { goto B24; }
if ((((namespace\__loadI328U((((namespace\__loadI32($l2 + 1768)) + $l4) & 0xFFFFFFFF))) !== 1))) { goto B30; }
F873::run(($l2 + 56) & 0xFFFFFFFF, ($l2 + 1624) & 0xFFFFFFFF, $l6);
$l8 = (namespace\__loadI64($l2 + 72));
namespace\__storeI64($l2 + 1616, $l8);
namespace\__storeI64($l2 + 1608, (namespace\__loadI64($l2 + 64)));
namespace\__storeI64($l2 + 1600, (namespace\__loadI64($l2 + 56)));
F1744::run(($l2 + 32) & 0xFFFFFFFF, ($l2 + 1600) & 0xFFFFFFFF);
namespace\__storeI32($l2 + 84, 0);
$l9 = (namespace\__loadI64($l2 + 48));
namespace\__storeI64($l2 + 96, $l9);
$l10 = (namespace\__loadI64($l2 + 40));
namespace\__storeI64($l2 + 88, $l10);
$l11 = (namespace\__loadI32($l2 + 32));
namespace\__storeI32($l2 + 80, $l11);
if ((($l8 < 1))) { goto B54; }
namespace\f64(($l2 + 1600) & 0xFFFFFFFF);
B54:
$l12 = 0;
$l13 = (int)(($l9 < -6917529027641081856));
if ((((($l13) ? (((($l9 >> 56) & 255)) & 31) : $l10) !== 3))) { goto B60; }
$l12 = (int)(((namespace\f21(($l13) ? (($l2 + 80) & 0xFFFFFFFF) : $l11, 1056717, 3)) === 0));
B60:
if ((($l9 < 1))) { goto B67; }
namespace\f64(($l2 + 80) & 0xFFFFFFFF);
B67:
if (($l12)) { goto B29; }
B30:
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l4 = ($l4 + 28) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
B29:
break;
}
namespace\__storeI32($l2 + 1900, $l6);
F1744::run(($l2 + 8) & 0xFFFFFFFF, $l1);
namespace\__storeI32($l2 + 1580, 0);
$l9 = (namespace\__loadI64($l2 + 24));
namespace\__storeI64($l2 + 1592, $l9);
namespace\__storeI64($l2 + 1584, (namespace\__loadI64($l2 + 16)));
namespace\__storeI32($l2 + 1576, (namespace\__loadI32($l2 + 8)));
$l7 = $l7 << (32 & 63);
$l4 = (namespace\f341(($l2 + 1576) & 0xFFFFFFFF, 1228288));
if ((($l9 < 1))) { goto B95; }
namespace\f64(($l2 + 1576) & 0xFFFFFFFF);
B95:
$l3 = $l7 | 1;
if (((($l4 & 1) === 0))) { goto B24; }
F1388::run(($l2 + 104) & 0xFFFFFFFF, ($l2 + 1624) & 0xFFFFFFFF, 0.0, 0.0);
$l14 = (F1745::run(($l2 + 1624) & 0xFFFFFFFF, $l6, ($l2 + 104) & 0xFFFFFFFF, 1));
F338::run(($l2 + 104) & 0xFFFFFFFF);
namespace\__storeF64($l2 + 1888, $l14);
B24:
namespace\__copy($__bloodpdfEngineM, $l0, ($l2 + 1624) & 0xFFFFFFFF, 280);
namespace\__storeI64($l0 + 280, $l3);
$__bloodpdfEngineG0 = ($l2 + 1904) & 0xFFFFFFFF;
}
}
