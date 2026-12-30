using System.Threading.Channels;

namespace Arcade.Api;

public class TableNews
{
    // holds one piece of news only, because ten new rounds need one new table
    private readonly Channel<bool> _news = Channel.CreateBounded<bool>(
        new BoundedChannelOptions(1) { FullMode = BoundedChannelFullMode.DropWrite });

    public void Tell() => _news.Writer.TryWrite(true);

    public IAsyncEnumerable<bool> ListenAsync(CancellationToken stop) => _news.Reader.ReadAllAsync(stop);
}
