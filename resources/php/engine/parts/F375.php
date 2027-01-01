<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F375 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l3 = 0;
$l2 = ($l0 + 72) & 0xFFFFFFFF;
$l0 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === 0))) { goto B5; }
$l3 = (namespace\__loadI32($l2));
$l0 = (($l3 > $l0)) ? $l3 : $l0;
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
$l2 = ($l2 + 96) & 0xFFFFFFFF;
continue 1;
}
B5:
return $l0;
}
}
