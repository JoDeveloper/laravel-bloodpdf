<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1286 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
if ((($l0 > 65535))) { goto B7; }
$l1 = 4294967295;
$l2 = 1223616;
$l3 = 32;
$l4 = $l0 & 65535;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B7; }
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l5 = (namespace\__loadI3216U($l2));
$l2 = ($l2 + 2) & 0xFFFFFFFF;
if ((($l5 !== $l4))) { continue 1; }
break;
}
$l0 = (namespace\__loadI3216U(((((($l1 ^ 1) << (1 & 31)) & 0xFFFFFFFF) + 1223616) & 0xFFFFFFFF)));
B7:
return $l0;
}
}
