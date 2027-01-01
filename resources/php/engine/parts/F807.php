<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F807 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l3 = 0;
$l5 = 0;
$l6 = 0;
$l3 = 0;
$l4 = (F811::run($l1));
if ((($l2 <= (1.0)))) { goto B8; }
if (((($l4 & 1) === 0))) { goto B8; }
$l2 = $l2 + (0.05);
$l5 = (namespace\__loadI64($l1 + 40));
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l5 === 0))) === 0))) { goto B19; }
$l3 = 0;
goto B8;
B19:
$l6 = ((namespace\__loadI32($l1 + 32)) + $l4) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l6 + 40) & 0xFFFFFFFF))) === 0))) { goto B25; }
if (((((int)(((F818::run($l0, $l6)) > $l2))) === 0))) { goto B25; }
$l3 = 1;
if ((((F819::run($l0, $l6, 1, 0)) <= $l2))) { goto B8; }
B25:
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l4 = ($l4 + 104) & 0xFFFFFFFF;
continue 1;
}
B8:
return $l3;
}
}
