<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F324 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI64($l1 + 16));
$l4 = (namespace\__loadI64($l1 + 8));
$l5 = $l4;
$l6 = (namespace\__loadI32($l1));
$l1 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B17; }
namespace\__storeI64($l2 + 40, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l2 + 32, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l2 + 24, (namespace\__loadI64($l1)));
if ((($l3 !== 0))) { goto B29; }
$l7 = (namespace\__loadI64($l2 + 40));
if ((($l7 > 0))) { goto B32; }
if ((($l7 !== -5764607523034234880))) { goto B28; }
B32:
namespace\f115(($l2 + 24) & 0xFFFFFFFF);
B29:
$l7 = (namespace\__loadI64($l2 + 40));
B28:
namespace\__store24($l2, 0, 23, 1094480);
$l8 = (namespace\__loadI64($l2 + 32));
$l9 = (namespace\__loadI32($l2 + 28));
$l10 = (namespace\__loadI32($l2 + 24));
if (((((namespace\f325(($l2 + 24) & 0xFFFFFFFF, $l2)) & 1) === 0))) { goto B56; }
F326::run($l0, ($l2 + 24) & 0xFFFFFFFF);
if ((($l7 < 1))) { goto B55; }
namespace\f64(($l2 + 24) & 0xFFFFFFFF);
goto B55;
B56:
F327::run($l0, $l10, $l9, $l8, $l7);
B55:
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
B17:
$l5 = (namespace\__loadI64(0 + 1299352));
$l7 = $l5 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l7 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1)))) | ($l5 & -4294967296));
namespace\f315($l6, ($l6) ? ((($l3 === 0)) ? $l4 : 0) : $l4, $l3);
namespace\__storeI6432(0 + 1299352, $l5);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
}
}
