<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F886 {
public static function run($l0, $l1) {
$l3 = 0;
$l2 = (namespace\__loadI328U($l1));
$t2 = (namespace\__loadI328U($l0));
if ($t2 === 0) { goto B7; } elseif ($t2 === 1) { goto B6; } elseif ($t2 === 2) { goto B5; } else { goto B7; }
B7:
$l3 = 0;
if (($l2 & 255)) { goto B4; }
$s0 = (F161::run(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF));
return $s0;
B6:
$s0 = (int)((($l2 & 255) === 1));
return $s0;
B5:
$l3 = (int)((($l2 & 255) === 2));
B4:
return $l3;
}
}
