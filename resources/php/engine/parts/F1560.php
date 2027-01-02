<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1560 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0;
$l7 = (namespace\__loadI64($l3 + 8));
if ((($l7 !== 0))) { goto B6; }
if ((((namespace\__loadI64((($l0 + 2200) & 0xFFFFFFFF))) === 0))) { goto B11; }
$l7 = (namespace\__loadI64((((namespace\__loadI32($l0 + 2192)) + 8) & 0xFFFFFFFF)));
if ((($l7 === 0))) { goto B11; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B20; }
namespace\__fill($__bloodpdfEngineM, $l5, 0, 64);
F1889::run($l3, $l5);
F1000::run($l4, 0);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
continue 1;
}
B20:
$l6 = (namespace\__loadI64($l3 + 8));
$l7 = $l6;
if ((($l6 !== 0))) { goto B6; }
B11:
if ((($l2 === 0))) { goto B39; }
namespace\__copy($__bloodpdfEngineM, ($l5 + 64) & 0xFFFFFFFF, $l1, 64);
goto B38;
B39:
namespace\__fill($__bloodpdfEngineM, ($l5 + 64) & 0xFFFFFFFF, 0, 64);
B38:
F1889::run($l3, ($l5 + 64) & 0xFFFFFFFF);
F1000::run($l4, 0);
$l7 = $l6;
B6:
$__bloodpdfEngineG0 = ($l5 + 128) & 0xFFFFFFFF;
return $l7;
}
}
