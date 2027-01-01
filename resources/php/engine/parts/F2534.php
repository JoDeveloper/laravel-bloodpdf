<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2534 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineG0;
$l7 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l6 = $l6 & 255;
if ((($l6 !== 1))) { goto B5; }
F2135::run(($l7 + 8) & 0xFFFFFFFF, $l4, $l5, 1, ($l0 + 280) & 0xFFFFFFFF);
$l6 = (namespace\__loadI32($l7 + 8));
$l5 = (namespace\__loadI64($l7 + 16));
F2508::run($l0, $l1, $l2, $l3, (($l5 === 0)) ? 1299072 : $l6, $l5, 1);
if ((((namespace\__loadI64($l7 + 24)) === 0))) { goto B4; }
namespace\f85($l6);
goto B4;
B5:
F2508::run($l0, $l1, $l2, $l3, $l4, $l5, (int)(($l6 === 2)));
B4:
$__bloodpdfEngineG0 = ($l7 + 32) & 0xFFFFFFFF;
}
}
