<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1690 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
$l1 = 0;
$l3 = 0;
$l4 = 0;
$l1 = 0;
$l2 = (namespace\__loadI64((($l0 + 40) & 0xFFFFFFFF)));
if ((($l2 === 0))) { goto B6; }
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l3 = 102;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
if (((((int)(($l2 === 0))) === 0))) { goto B15; }
$l1 = 1;
goto B6;
B15:
$l4 = ((namespace\__loadI32($l0 + 32)) + $l3) & 0xFFFFFFFF;
$l3 = ($l3 + 104) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l4)) === 3))) { continue 1; }
break;
}
B6:
return $l1;
}
}
