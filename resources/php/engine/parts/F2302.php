<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2302 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l2 = 0;
$l3 = 0;
$l1 = __add64($l1, 1);
$l2 = 0;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l1 = __add64($l1, -1);
$t0 = (((int)(($l1 === 0))) === 0);
if ($t0) { break 1; }
$s0 = $l2;
return $s0;
} while (false);
$t1 = F2304::run($l0, $l3);
$l3 = $t1;
$l0 = ($l0 + 624) & 0xFFFFFFFF;
$l2 = __add64($l2, (((int)(($l3 === 0)))));
$t2 = __ltu64($l2, 4096);
if ($t2) { continue 1; }
break;
}
return 4096;
}
}
