# Contributing

## Changing a checkpoint

A checkpoint is the result of a course, so its code and the text of the course say the same thing.

1. Change the checkpoint of the first lesson that has the problem.
2. Make the same change in each later checkpoint of the same path, because each folder is a full copy.
3. Run the tests of each folder that changed.
4. Say in the pull request which lesson the change comes from.

## Adding a checkpoint

- The folder is `<path>/<number>-<lesson>`, with two digits for the number, such as `dotnet/01-csharp-types`.
- It has a `README.md` that says what the lesson adds, and how to build, test and run the code.
- It builds and passes its tests alone, with no file from another folder.
- It pins its tools and its packages to exact versions.
- The pipeline builds and tests it.
- The [README](README.md) lists it.

## Pipeline

The pipeline checks the Markdown and YAML files on each pull request, then the format, the build and the tests of each checkpoint.
A new checkpoint has its own job in `.github/workflows/ci.yml`, so a failure names its lesson.
