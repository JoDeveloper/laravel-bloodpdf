<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1431 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l0 = ($l0 + 104) & 0xFFFFFFFF;
$l2 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t0 = ($l1 !== $l2);
if ($t0) { break 1; }
$l2 = $l1;
break 3;
} while (false);
do {
do {
do {
$t1 = __loadI328U((($l0 + 4294967264) & 0xFFFFFFFF));
$t2 = ($t1 + 4294967295) & 0xFFFFFFFF;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 5; } elseif ($t2 === 2) { break 5; } elseif ($t2 === 3) { break 5; } elseif ($t2 === 4) { break 3; } elseif ($t2 === 5) { break 2; } elseif ($t2 === 6) { break 3; } else { break 5; }
} while (false);
$t3 = __loadI328U($l0);
$t4 = ($t3 !== 1);
if ($t4) { break 4; }
break 2;
} while (false);
$t5 = __loadI32((($l0 + 4294967272) & 0xFFFFFFFF));
$t6 = F259::run($t5);
$l3 = $t6;
$t7 = __loadF64($l3 + 96);
$t8 = ($t7 > (0.0));
if ($t8) { break 3; }
$t9 = __loadF64($l3 + 112);
$t10 = ($t9 > (0.0));
if ($t10) { break 3; }
$t11 = __loadF64($l3 + 104);
$t12 = ($t11 != (0.0));
if ($t12) { break 3; }
$t13 = __loadF64($l3 + 120);
$t14 = ($t13 != (0.0));
if ($t14) { break 3; }
} while (false);
$l2 = __add64($l2, 1);
$l0 = ($l0 + 304) & 0xFFFFFFFF;
continue 1;
}
} while (false);
return (int)(__ltu64($l2, $l1));
}
}
