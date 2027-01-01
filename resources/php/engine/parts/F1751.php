<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1751 {
public static function run($l0, $l1, $l2) {
$l2 = \abs($l2);
$l1 = namespace\__fdiv($l1, $l2);
$t0 = ($l0 + 4294967295) & 0xFFFFFFFF;
if ($t0 === 0) { goto B6; } elseif ($t0 === 1) { goto B5; } elseif ($t0 === 2) { goto B4; } else { goto B3; }
B6:
$l1 = \ceil($l1);
goto B2;
B5:
$l1 = \floor($l1);
goto B2;
B4:
$l1 = namespace\__ftrunc($l1);
goto B2;
B3:
$l1 = \floor(($l1 + (0.5)));
B2:
return $l2 * $l1;
}
}
