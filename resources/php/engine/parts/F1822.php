<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1822 {
public static function run($l0) {
$l0 = __add64(($l0 ^ (__mul64(435776, -7046029254386353131))), -7046029254386353131);
$l0 = __mul64(((__shru64($l0, 30)) ^ $l0), -4658895280553007687);
$l0 = __mul64(((__shru64($l0, 27)) ^ $l0), -7723592293110705685);
$l0 = ((__shru64($l0, 31)) ^ $l0) & 268435455;
return (__ltu64(1, $l0)) ? $l0 : 1;
}
}
