<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1608 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = 0;
$l3 = ($l3 + 4294967216) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ((int)(($l4 !== 0))) & ((int)(($t0 !== 0)));
$t1 = ($l7 === 0);
if ($t1) { break 2; }
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$l3 = ($l3 + 80) & 0xFFFFFFFF;
$t2 = F992::run($l0, $l1, $l2, $l3, $l5, $l6);
$t3 = (($t2 & 1) === 0);
if ($t3) { continue 1; }
break;
}
} while (false);
return $l7;
}
}
