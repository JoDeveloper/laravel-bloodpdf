<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1919 {
public static function run($l0, $l1) {
$l2 = 0.0;
$l2 = 0.0;
$t1 = (namespace\__loadI328U($l0 + 16));
if ($t1 === 0) { goto B3; } elseif ($t1 === 1) { goto B6; } elseif ($t1 === 2) { goto B5; } elseif ($t1 === 3) { goto B4; } elseif ($t1 === 4) { goto B3; } elseif ($t1 === 5) { goto B3; } elseif ($t1 === 6) { goto B3; } elseif ($t1 === 7) { goto B3; } elseif ($t1 === 8) { goto B3; } elseif ($t1 === 9) { goto B3; } elseif ($t1 === 10) { goto B3; } else { goto B3; }
B6:
$s0 = (namespace\__loadF64($l0));
return $s0;
B5:
$t3 = namespace\__loadF64($l0 + 8);
$s0 = $l1 * (namespace\__fdiv($t3, (100.0)));
return $s0;
B4:
$t4 = namespace\__loadF64($l0);
$t5 = namespace\__loadF64($l0 + 8);
$l2 = $t4 + ($l1 * (namespace\__fdiv($t5, (100.0))));
B3:
return $l2;
}
}
