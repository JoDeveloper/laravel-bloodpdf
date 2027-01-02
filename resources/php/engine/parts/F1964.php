<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1964 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 1.0E+18;
if ((($l5 >= 32))) { goto B11; }
if ((((namespace\__loadI328U($l0 + 106)) !== 3))) { goto B14; }
F446::run($l6, $l0, $l1, $l3, $l4);
$l7 = (namespace\__loadF64($l6));
goto B11;
B14:
$l7 = 1.0E+18;
$l8 = (namespace\__loadI64((($l0 + 40) & 0xFFFFFFFF)));
if ((($l8 !== 0))) { goto B24; }
$l9 = (namespace\__loadI6416U($l0 + 104));
if ((($l9 === 0))) { goto B24; }
$l10 = (namespace\__loadI6432U($l0 + 100));
$l7 = 1.0E+18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B24; }
$l11 = (F570::run($l2, $l10));
$l7 = (($l11 < $l7)) ? $l11 : $l7;
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
continue 1;
}
B24:
$l12 = ($l5 + 1) & 0xFFFFFFFF;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B11; }
$l11 = (F1964::run(((namespace\__loadI32($l0 + 32)) + $l5) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l12));
$l7 = (($l11 < $l7)) ? $l11 : $l7;
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l5 = ($l5 + 112) & 0xFFFFFFFF;
continue 1;
}
B11:
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
return $l7;
}
}
