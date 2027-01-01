<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1941 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0.0;
if ((($l4 >= 32))) { goto B9; }
if ((((namespace\__loadI328U($l0 + 102)) !== 3))) { goto B12; }
F459::run($l5, $l0, $l1, $l2, $l3);
$l6 = (namespace\__loadF64($l5 + 16));
goto B9;
B12:
$l7 = ($l4 + 1) & 0xFFFFFFFF;
$l8 = (namespace\__loadI64($l0 + 40));
$l6 = 0.0;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B9; }
$l9 = (F1941::run(((namespace\__loadI32($l0 + 32)) + $l4) & 0xFFFFFFFF, $l1, $l2, $l3, $l7));
$l6 = (($l9 > $l6)) ? $l9 : $l6;
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l4 = ($l4 + 104) & 0xFFFFFFFF;
continue 1;
}
B9:
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
return $l6;
}
}
