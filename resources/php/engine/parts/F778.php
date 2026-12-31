<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F778 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l0 = ($l0 + 4294967192) & 0xFFFFFFFF;
$l4 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t0 = ($l1 !== $l4);
if ($t0) { break 1; }
$l4 = $l1;
break 3;
} while (false);
$l4 = __add64($l4, 1);
$l0 = ($l0 + 104) & 0xFFFFFFFF;
$t1 = F885::run($l0, $l2, $l3, 0);
$t2 = (($t1 & 1) === 0);
if ($t2) { continue 1; }
break;
}
$l4 = __add64($l4, -1);
} while (false);
return (int)(__ltu64($l4, $l1));
}
}
