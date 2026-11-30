<table class="mat">
    @foreach ($m as $row)
        <tr>
            @foreach ($row as $j => $v)
                <td class="{{ (isset($split) && $split !== null && $j === $split - 1) ? 'sep' : '' }}">{{ $v }}</td>
            @endforeach
        </tr>
    @endforeach
</table>
